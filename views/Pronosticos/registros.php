<?php


$equiposPorId = $equiposPorId ?? [];
$pronosticosPorPartido = $pronosticosPorPartido ?? [];
$puntosPorPartido = $puntosPorPartido ?? [];
$fase = [
    4 => 'Deiciseisavos',
    5 => 'Octavos',
    6 => 'Cuartos',
    7 => 'Semifinal',
    8 => 'Tercer puesto',
    9 => 'Final',
];


$urlEscudo = static function (string $base, ?string $logo): ?string {
    $logo = trim((string) $logo);
    if ($logo === '') {
        return null;
    }
    $archivo = preg_match('/\.\w{2,4}$/i', $logo) ? $logo : $logo . '.webp';
    $base = str_replace('public/', '', $archivo);
    return $base;
};
$imgBase = s($assetUrl ?? app_asset_url()) . '/build/img';

$zonaPartidos = new DateTimeZone('America/Bogota');
$fechaHoy = (new DateTimeImmutable('now', $zonaPartidos))->format('Y-m-d');

$esPartidoDeHoy = static function (?string $hraPartido) use ($zonaPartidos, $fechaHoy): bool {
    $hraPartido = trim((string) $hraPartido);
    if ($hraPartido === '') {
        return false;
    }

    try {
        $fechaPartido = new DateTimeImmutable($hraPartido, $zonaPartidos);
    } catch (Throwable) {
        return false;
    }

    return $fechaPartido->format('Y-m-d') === $fechaHoy;
};

$hayPartidosHoy = false;
foreach ($partidos ?? [] as $partidoHoy) {
    if ($esPartidoDeHoy($partidoHoy->hra_partido ?? '')) {
        $hayPartidosHoy = true;
        break;
    }
}

$anclaPartidosHoyAsignada = false;
?>
<div class="contenedor-principal registro-pronosticos-pagina">
    <div class="registro-pronosticos-pagina__principal">
        <div class="pronosticos-encabezado registro-pronosticos-encabezado">
            <div class="registro-pronosticos-encabezado__texto">
                <h2>Registro de pronósticos</h2>
                <p>Indica el marcador que pronosticas para cada partido disponible.</p>
            </div>
        </div>

        <?php if (empty($partidos) || $usuario->pago == 0): ?>
            <p class="registro-partidos__vacio">
                No hay partidos liberados aún. Cuando un administrador libere jornadas, aparecerán aquí.
                <?php if ($usuario->pago == 0): ?>
            <p class="registro-partidos__vacio">
                No has realizado el pago de inscripción.
            </p>
        <?php endif; ?>
        </p>
    <?php else: ?>
        <div class="registro-partidos">
            <button
                type="button"
                class="btn btn--secundario registro-partidos__btn-hoy"
                data-ir-partidos-hoy
                <?php if (!$hayPartidosHoy): ?>disabled aria-disabled="true"<?php endif; ?>
            >
                Ir a partidos hoy
            </button>
            <?php if (!$hayPartidosHoy): ?>
                <p class="registro-partidos__sin-hoy">No hay partidos programados para hoy.</p>
            <?php endif; ?>
            <?php
            $jornadaCabecera = null;

            foreach ($partidos as $partido):
                $idLocal = (int) ($partido->id_eqL ?? 0);
                $idVis = (int) ($partido->id_eqV ?? 0);
                $eqL = $equiposPorId[$idLocal] ?? null;
                $eqV = $equiposPorId[$idVis] ?? null;
                $nombreL = $eqL->nombre ?? 'Local';
                $nombreV = $eqV->nombre ?? 'Visitante';
                $srcL = $urlEscudo($assetUrl ?? app_asset_url(), $eqL->logo ?? '');
                $srcV = $urlEscudo($assetUrl ?? app_asset_url(), $eqV->logo ?? '');
                $hora = trim((string) ($partido->hra_partido ?? ''));
                $partidoEsHoy = $esPartidoDeHoy($hora);
                $idAnclaHoy = '';
                if ($partidoEsHoy && !$anclaPartidosHoyAsignada) {
                    $idAnclaHoy = ' id="partidos-hoy"';
                    $anclaPartidosHoyAsignada = true;
                }
                $j = $partido->jornada ?? '';
                $pronosticoActual = $pronosticosPorPartido[(int) $partido->id] ?? null;
                $valorLocal = $pronosticoActual ? (int) ($pronosticoActual->marcador_local ?? 0) : null;
                $valorVisitante = $pronosticoActual ? (int) ($pronosticoActual->marcador_visitante ?? 0) : null;
                $puedeEditarPronostico = $partido->permiteEdicionPronostico();
                $limiteEdicion = $partido->limiteEdicionPronostico();
                $textoLimiteEdicion = $limiteEdicion ? $limiteEdicion->format('d/m/Y H:i') : '';
                $limiteIso = $limiteEdicion ? $limiteEdicion->format('c') : '';
                $segundosRestantes = $limiteEdicion
                    ? max(0, $limiteEdicion->getTimestamp() - time())
                    : 0;
                $puntosGanados = $puntosPorPartido[(int) $partido->id] ?? null;
                $resultadoOficialDisponible = $puntosGanados !== null;
                if ($jornadaCabecera !== $j):
                    $jornadaCabecera = $j;
            ?>
                    <h3 class="registro-partidos__jornada-titulo"><?php if ((int) $j > 3): ?><?php echo s($fase[(int) $j] ?? (string) $j); ?>
                    <?php else: ?> Jornada <?php echo s((string) $j); ?> <?php endif; ?>
                    </h3>
                <?php endif; ?>
                       
                <div
                    class="registro-partidos__item<?php echo $puedeEditarPronostico ? '' : ' registro-partidos__item--cerrado'; ?><?php echo $partidoEsHoy ? ' registro-partidos__item--hoy' : ''; ?>"
                    <?php echo $idAnclaHoy; ?>
                    data-partido-id="<?php echo (int) $partido->id; ?>"
                    data-usuario-id="<?php echo (int) ($_SESSION['id'] ?? 0); ?>"
                    <?php if ($partidoEsHoy): ?>data-partido-hoy="1"<?php endif; ?>
                    <?php if (!$puedeEditarPronostico): ?>data-edicion-cerrada="1" <?php endif; ?>>
                    <div class="registro-partidos__principal">
                        <article class="registro-partidos__card" aria-labelledby="partido-<?php echo (int) $partido->id; ?>-titulo">
                            <div class="registro-partidos__meta">
                                <span id="partido-<?php echo (int) $partido->id; ?>-titulo" class="registro-partidos__vs-label">
                                    Partido #<?php echo (int) $partido->id; ?>
                                </span>
                                <?php if ($hora !== ''): ?>
                                    <?php
                                    $datetimeIso = $hora;
                                    $fechaPartidoStr = '';
                                    try {
                                        $dtPartido = new DateTimeImmutable($hora, $zonaPartidos);
                                        $datetimeIso = $dtPartido->format('c');
                                        $fechaPartidoStr = $dtPartido->format('Y-m-d');
                                    } catch (Throwable) {
                                    }
                                    ?>
                                    <time
                                        class="registro-partidos__hora"
                                        datetime="<?php echo s($datetimeIso); ?>"
                                        <?php if ($fechaPartidoStr !== ''): ?>data-fecha-partido="<?php echo s($fechaPartidoStr); ?>"<?php endif; ?>
                                    >
                                        <?php echo s($hora); ?>
                                    </time>
                                <?php endif; ?>
                            </div>

                            <div class="registro-partidos__fila">
                                <div class="registro-partidos__equipo registro-partidos__equipo--local">
                                    <div class="registro-partidos__escudo-wrap">
                                        <?php if ($srcL): ?>
                                            <img
                                                class="registro-partidos__escudo"
                                                src="<?php echo s($srcL); ?>"
                                                alt=""
                                                width="104"
                                                height="104"
                                                loading="lazy">
                                        <?php else: ?>
                                            <span class="registro-partidos__escudo registro-partidos__escudo--placeholder" aria-hidden="true">
                                                <?php echo s(mb_substr($nombreL, 0, 1, 'UTF-8')); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="registro-partidos__nombre-equipo"><?php echo s($nombreL); ?></span>
                                </div>

                                <div class="registro-partidos__marcadores" role="group" aria-label="Marcador pronosticado">
                                    <label class="registro-partidos__marcador-label">
                                        <span class="visually-hidden"><?php echo s($nombreL); ?> goles</span>
                                        <input
                                            type="number"
                                            class="registro-partidos__input-marcador"
                                            data-marcador="local"
                                            name="marcador[<?php echo (int) $partido->id; ?>][local]"
                                            inputmode="numeric"
                                            min="0"
                                            max="99"
                                            step="1"
                                            placeholder="0"
                                            autocomplete="off"
                                            <?php if (!$puedeEditarPronostico): ?>readonly disabled<?php endif; ?>
                                            value="<?php echo is_null($valorLocal) ? '' : s((string) $valorLocal); ?>">
                                    </label>
                                    <span class="registro-partidos__separador" aria-hidden="true">—</span>
                                    <label class="registro-partidos__marcador-label">
                                        <span class="visually-hidden"><?php echo s($nombreV); ?> goles</span>
                                        <input
                                            type="number"
                                            class="registro-partidos__input-marcador"
                                            data-marcador="visitante"
                                            name="marcador[<?php echo (int) $partido->id; ?>][visitante]"
                                            inputmode="numeric"
                                            min="0"
                                            max="99"
                                            step="1"
                                            placeholder="0"
                                            autocomplete="off"
                                            <?php if (!$puedeEditarPronostico): ?>readonly disabled<?php endif; ?>
                                            value="<?php echo is_null($valorVisitante) ? '' : s((string) $valorVisitante); ?>">
                                    </label>
                                </div>

                                <div class="registro-partidos__equipo registro-partidos__equipo--visitante">
                                    <div class="registro-partidos__escudo-wrap">
                                        <?php if ($srcV): ?>
                                            <img
                                                class="registro-partidos__escudo"
                                                src="<?php echo s($srcV); ?>"
                                                alt=""
                                                width="104"
                                                height="104"
                                                loading="lazy">
                                        <?php else: ?>
                                            <span class="registro-partidos__escudo registro-partidos__escudo--placeholder" aria-hidden="true">
                                                <?php echo s(mb_substr($nombreV, 0, 1, 'UTF-8')); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="registro-partidos__nombre-equipo"><?php echo s($nombreV); ?></span>
                                </div>
                            </div>

                            <?php if ($limiteIso !== ''): ?>
                                <div
                                    class="pronostico-plazo<?php echo $puedeEditarPronostico ? '' : ' pronostico-plazo--cerrado'; ?>"
                                    data-pronostico-timer
                                    data-limite="<?php echo s($limiteIso); ?>"
                                    data-segundos-inicial="<?php echo (int) $segundosRestantes; ?>"
                                    <?php if (!$puedeEditarPronostico): ?>data-expirado="1" <?php endif; ?>
                                    aria-live="polite"
                                    aria-atomic="true">
                                    <div class="pronostico-plazo__linea">
                                        <span class="pronostico-plazo__aviso" data-timer-titulo>
                                            <?php echo $puedeEditarPronostico ? 'Plazo abierto' : 'Plazo cerrado'; ?>
                                        </span>
                                        <span class="pronostico-plazo__estado" data-timer-badge<?php echo $puedeEditarPronostico ? ' hidden' : ''; ?>>
                                            <?php echo $puedeEditarPronostico ? 'Abierto' : 'Cerrado'; ?>
                                        </span>
                                    </div>

                                    <p class="pronostico-plazo__frase" data-timer-texto>
                                        <?php echo $puedeEditarPronostico ? 'Calculando tiempo restante…' : 'El registro ya no está disponible.'; ?>
                                    </p>

                                    <p class="pronostico-plazo__digital" aria-hidden="true">
                                        <span class="pronostico-plazo__parte" data-timer-unidad-dias hidden>
                                            <span class="pronostico-plazo__valor" data-timer-d>0</span><small>d</small>
                                        </span>
                                        <span class="pronostico-plazo__parte">
                                            <span class="pronostico-plazo__valor" data-timer-h>00</span><small>h</small>
                                        </span>
                                        <span class="pronostico-plazo__parte">
                                            <span class="pronostico-plazo__valor" data-timer-m>00</span><small>m</small>
                                        </span>
                                        <span class="pronostico-plazo__parte">
                                            <span class="pronostico-plazo__valor" data-timer-s>00</span><small>s</small>
                                        </span>
                                    </p>

                                    <div class="pronostico-plazo__barra" aria-hidden="true">
                                        <span class="pronostico-plazo__barra-fill" data-timer-barra style="width: 100%;"></span>
                                    </div>

                                    <p class="pronostico-plazo__limite" data-timer-detalle>
                                        <?php if ($puedeEditarPronostico): ?>
                                            Límite: <?php echo s($textoLimiteEdicion); ?> (1 h antes del partido).
                                        <?php else: ?>
                                            Cerró el <?php echo s($textoLimiteEdicion); ?>.
                                        <?php endif; ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </article>
                        <aside class="registro-partidos__resultado">
                            <?php if ($resultadoOficialDisponible): ?>
                                <p class="registro-partidos__resultado-titulo">Marcador oficial</p>
                                <p class="registro-partidos__resultado-valor">
                                    <?php echo (int) $partido->mar_Lo; ?> - <?php echo (int) $partido->mar_V; ?>
                                </p>
                                <?php if ($puntosGanados !== null): ?>
                                    <p class="registro-partidos__resultado-puntos-label">Puntos ganados</p>
                                    <p class="registro-partidos__resultado-puntos">
                                        <?php echo (int) $puntosGanados; ?> pts
                                    </p>
                                <?php else: ?>
                                    <p class="registro-partidos__resultado-pendiente">Puntos pendientes de actualizar.</p>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="registro-partidos__resultado-titulo">Marcador No Registrado</p>
                                <p class="registro-partidos__resultado-pendiente">Aún no se ha registrado el resultado de este partido.</p>
                            <?php endif; ?>
                        </aside>
                    </div>
                    <?php if ($puedeEditarPronostico): ?>
                        <button
                            type="button"
                            class="btn btn--principal btn-guardar"
                            data-partido-id="<?php echo (int) $partido->id; ?>"
                            data-usuario-id="<?php echo (int) ($_SESSION['id'] ?? 0); ?>"
                            aria-label="Guardar pronóstico del partido <?php echo (int) $partido->id; ?>"
                            <?php echo $puedeEditarPronostico ? '' : 'disabled'; ?>>
                            Guardar
                        </button>
                    <?php endif; ?>
                    <?php if (!$puedeEditarPronostico): ?>
                        <p class="registro-partidos__aviso-plazo">
                            <?php if ($textoLimiteEdicion !== ''): ?>
                                Plazo cerrado: solo se podía registrar o editar hasta el <?php echo s($textoLimiteEdicion); ?> (1 h antes del partido).
                            <?php else: ?>
                                No hay horario de partido válido; no se pueden guardar pronósticos hasta que un administrador lo configure.
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                    <p class="registro-partidos__estado-guardado" aria-live="polite">
                        <?php
                        if ($pronosticoActual && $puedeEditarPronostico) {
                            echo 'Ya tienes un pronóstico guardado para este partido.';
                        } elseif ($pronosticoActual && !$puedeEditarPronostico) {
                            echo 'Pronóstico registrado; el plazo de edición ya cerró.';
                        }
                        ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    </div>

    <aside class="registro-pronosticos-pagina__emblema" aria-hidden="true">
        <picture class="registro-pronosticos-pagina__emblema-marco">
            <source srcset="<?php echo $imgBase; ?>/mun03.avif" type="image/avif">
            <img
                class="registro-pronosticos-pagina__emblema-img"
                src="<?php echo $imgBase; ?>/mun03.webp"
                alt=""
                width="160"
                height="200"
                loading="lazy">
        </picture>
    </aside>
</div>