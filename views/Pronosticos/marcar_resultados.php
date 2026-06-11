<?php
$equiposPorId = $equiposPorId ?? [];
$partidos = $partidos ?? [];
$guardadoOk = $guardadoOk ?? false;

$valorMarcador = static function ($valor): string {
    if ($valor === null || $valor === '') {
        return '';
    }
    return (string) (int) $valor;
};

$urlEscudo = static function (string $base, ?string $logo): ?string {
    $logo = trim((string) $logo);
    if ($logo === '') {
        return null;
    }
    $archivo = preg_match('/\.\w{2,4}$/i', $logo) ? $logo : $logo . '.webp';
    $base = str_replace('public/', '', $archivo);
    return $base;
};
?>

<div class="contenedor-principal">
    <div class="pronosticos-encabezado">
        <h2>Marcar resultados de partidos</h2>
        <p>Aqui puedes cargar los marcadores reales de las jornadas que estan abiertas.</p>
    </div>

    <?php if ($guardadoOk): ?>
        <p class="registro-partidos__estado-guardado">Resultados guardados correctamente.</p>
    <?php endif; ?>

    <?php if (empty($partidos)): ?>
        <p class="registro-partidos__vacio">No hay partidos con jornada abierta para marcar resultados.</p>
    <?php else: ?>
        <form method="POST" class="registro-partidos">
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
                $j = $partido->jornada ?? '';
                if ($jornadaCabecera !== $j):
                    $jornadaCabecera = $j;
            ?>
                    <h3 class="registro-partidos__jornada-titulo">Jornada <?php echo s((string) $j); ?></h3>
                <?php endif; ?>

                <div class="registro-partidos__item">
                    <article class="registro-partidos__card">
                        <div class="registro-partidos__meta">
                            <span class="registro-partidos__vs-label">Partido #<?php echo (int) $partido->id; ?></span>
                            <?php if ($hora !== ''): ?>
                                <time class="registro-partidos__hora"><?php echo s($hora); ?></time>
                            <?php endif; ?>
                        </div>

                        <div 
                        class="registro-partidos__fila">
                            <div class="registro-partidos__equipo registro-partidos__equipo--local">
                                <div class="registro-partidos__escudo-wrap">
                                    <?php if ($srcL): ?>
                                        <img
                                            class="registro-partidos__escudo"
                                            src="<?php echo s($srcL); ?>"
                                            alt=""
                                            width="56"
                                            height="56"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <span class="registro-partidos__escudo registro-partidos__escudo--placeholder" aria-hidden="true">
                                            <?php echo s(mb_substr($nombreL, 0, 1, 'UTF-8')); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="registro-partidos__nombre-equipo"><?php echo s($nombreL); ?></span>
                            </div>

                            <div class="registro-partidos__marcadores">
                                <label class="registro-partidos__marcador-label">
                                    <input
                                        type="number"
                                        class="registro-partidos__input-marcador"
                                        name="resultado[<?php echo (int) $partido->id; ?>][local]"
                                        min="0"
                                        max="99"
                                        step="1"
                                        value="<?php echo s($valorMarcador($partido->mar_Lo ?? null)); ?>"
                                        placeholder="—"
                                    >
                                </label>
                                <span class="registro-partidos__separador">—</span>
                                <label class="registro-partidos__marcador-label">
                                    <input
                                        type="number"
                                        class="registro-partidos__input-marcador"
                                        name="resultado[<?php echo (int) $partido->id; ?>][visitante]"
                                        min="0"
                                        max="99"
                                        step="1"
                                        value="<?php echo s($valorMarcador($partido->mar_V ?? null)); ?>"
                                        placeholder="—"
                                    >
                                </label>
                            </div>

                            <div class="registro-partidos__equipo registro-partidos__equipo--visitante">
                                <div class="registro-partidos__escudo-wrap">
                                    <?php if ($srcV): ?>
                                        <img
                                            class="registro-partidos__escudo"
                                            src="<?php echo s($srcV); ?>"
                                            alt=""
                                            width="56"
                                            height="56"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <span class="registro-partidos__escudo registro-partidos__escudo--placeholder" aria-hidden="true">
                                            <?php echo s(mb_substr($nombreV, 0, 1, 'UTF-8')); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="registro-partidos__nombre-equipo"><?php echo s($nombreV); ?></span>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn btn--principal">Guardar resultados</button>
            </div>
        </form>
    <?php endif; ?>
</div>
