<?php
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
$grupos = $grupos ?? [];
$escudos = catalogo_escudos_mundial();
$wcApi = $wcApi ?? ['error' => null, 'data' => null];
$wcMatch = is_array($wcApi['data'] ?? null) ? $wcApi['data'] : null;
$wcCompetition = is_array($wcMatch) && is_array($wcMatch['competition'] ?? null) ? $wcMatch['competition'] : [];
$wcSeason = is_array($wcMatch) && is_array($wcMatch['season'] ?? null) ? $wcMatch['season'] : [];
$wcArea = is_array($wcMatch) && is_array($wcMatch['area'] ?? null) ? $wcMatch['area'] : [];
$wcHome = is_array($wcMatch) && is_array($wcMatch['homeTeam'] ?? null) ? $wcMatch['homeTeam'] : [];
$wcAway = is_array($wcMatch) && is_array($wcMatch['awayTeam'] ?? null) ? $wcMatch['awayTeam'] : [];

$wcFormatearFecha = static function (?string $iso): string {
    if ($iso === null || $iso === '') {
        return '—';
    }

    try {
        $dt = new DateTimeImmutable($iso);
        return $dt->format('d/m/Y H:i') . ' UTC';
    } catch (\Exception) {
        return $iso;
    }
};

$wcMarcador = static function (array $match): string {
    $score = $match['score'] ?? null;
    if (!is_array($score)) {
        return 'vs';
    }

    $fullTime = $score['fullTime'] ?? null;
    if (is_array($fullTime) && $fullTime['home'] !== null && $fullTime['away'] !== null) {
        return (string) $fullTime['home'] . ' - ' . (string) $fullTime['away'];
    }

    $regular = $score['regularTime'] ?? null;
    if (is_array($regular) && $regular['home'] !== null && $regular['away'] !== null) {
        return (string) $regular['home'] . ' - ' . (string) $regular['away'];
    }

    $status = (string) ($match['status'] ?? '');
    if (in_array($status, ['SCHEDULED', 'TIMED', 'POSTPONED'], true)) {
        return 'vs';
    }

    return '—';
};

$wcEstado = static function (?string $status): string {
    $map = [
        'SCHEDULED' => 'Programado',
        'TIMED' => 'Confirmado',
        'IN_PLAY' => 'En juego',
        'PAUSED' => 'Descanso',
        'FINISHED' => 'Finalizado',
        'SUSPENDED' => 'Suspendido',
        'POSTPONED' => 'Pospuesto',
        'CANCELLED' => 'Cancelado',
        'AWARDED' => 'Adjudicado',
    ];

    return $map[$status ?? ''] ?? ($status ?? '—');
};

$wcFase = static function (?string $stage): string {
    $map = [
        'GROUP_STAGE' => 'Fase de grupos',
        'LAST_16' => 'Octavos de final',
        'QUARTER_FINALS' => 'Cuartos de final',
        'SEMI_FINALS' => 'Semifinal',
        'THIRD_PLACE' => 'Tercer puesto',
        'FINAL' => 'Final',
        'PLAYOFF_ROUND_1' => 'Repesca',
        'PLAYOFFS' => 'Playoffs',
    ];

    return $map[$stage ?? ''] ?? ($stage ?? '—');
};

$wcGrupo = static function (?string $group): string {
    if ($group === null || $group === '') {
        return '—';
    }

    if (preg_match('/GROUP_([A-Z])/i', $group, $m)) {
        return 'Grupo ' . strtoupper($m[1]);
    }

    return $group;
};
?>
<main class="portada-mundialito">
    <header class="portada-header">
        <div class="portada-header__contenedor contenedor-principal">
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="portada-header__logo" aria-label="Mundialito inicio">
                <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/Mundialito_New.webp" alt="" class="portada-header__logo-img">
                <span class="portada-header__logo-texto">Mundialito</span>
            </a>
            <div class="contenedor_enlaces">
                <a href="#grupos" class="portada-header__btn btn_enlaces">Grupos</a>
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/lista" class="portada-header__btn btn_enlaces">Lista Participantes</a>
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/login" class="portada-header__btn btn_enlaces">Iniciar sesión</a>
            </div>
        </div>
    </header>

    <section class="portada-hero">
        <div class="portada-hero__fondo" role="presentation" aria-hidden="true"></div>
        <div class="portada-hero__overlay"></div>

        <div class="portada-hero__contenido contenedor-principal">
            <p class="portada-hero__etiqueta">Torneo de pronósticos</p>
            <h1 class="portada-hero__titulo">Copa Mundial FIFA 2026</h1>
            <p class="portada-hero__subtitulo">Regístrate, pronostica los marcadores y compite por la mejor puntuación.</p>
            <a href="#reglas" class="portada-hero__enlace-reglas">Ver reglas del torneo</a>
        </div>
    </section>

    <section class="portada-reglas contenedor-principal" id="reglas">
        <h2 class="portada-reglas__titulo">Reglas del torneo</h2>
        <div class="portada-reglas__contenido">
            <div class="portada-reglas__bloque">
                <h3 class="portada-reglas__subtitulo">Planillas y plazos</h3>
                <p class="portada-reglas__texto">Cada semana se habilitan las planillas para que puedas colocar tus pronósticos de marcador. Podrás editar tus pronósticos hasta <strong>una hora antes</strong> de que inicie cada partido; después de ese momento ya no será posible modificarlos.</p>
                <p class="portada-reglas__texto">Solo los usuarios que hayan generado el <strong>pago de la inscripción</strong> podrán registrar sus marcadores y participar en la tabla de posiciones.</p>
                <p class="portada-reglas__texto">El premio se sortea segun el monto acumulado de los pagos de la inscripción. <strong>El primer lugar ganara el 70% del monto acumulado</strong>. El segundo lugar ganara el 20% y el tercer lugar ganara el 10%.</p>
            </div>
            <div class="portada-reglas__bloque portada-reglas__bloque--puntos">
                <h3 class="portada-reglas__subtitulo">Puntuación</h3>
                <ul class="portada-reglas__lista">
                    <li><span class="portada-reglas__puntos">⚽ 5 puntos</span> por acertar el resultado del partido (ganador o empate).</li>
                    <li><span class="portada-reglas__puntos">⚽ 10 puntos</span> por acertar el marcador exacto.</li>
                </ul>
            </div>
            <div class="portada-reglas__bloque portada-reglas__bloque--destacado">
                <p class="portada-reglas__texto">Solo los usuarios que hayan generado el <strong>pago de la inscripción</strong> podrán registrar sus marcadores y participar en la tabla de posiciones.</p>
            </div>
        </div>
    </section>

    <?php
    $modoNav = 'tabs';
    $claseExtra = 'contenedor-principal';
    include __DIR__ . '/../componentes/seccion_grupos.php';
    ?>

    <section class="portada-api-prueba contenedor-principal" id="proximo-partido" aria-labelledby="portada-proximo-partido-titulo">
        <h2 id="portada-proximo-partido-titulo" class="portada-api-prueba__titulo">Próximo partido</h2>


        <?php if (!empty($wcApi['error'])) : ?>
            <div class="portada-api-prueba__alerta" role="alert">
                <?php echo htmlspecialchars((string) $wcApi['error']); ?>
            </div>
        <?php elseif ($wcMatch === null || $wcHome === [] || $wcAway === []) : ?>
            <div class="portada-api-prueba__alerta" role="alert">No se recibieron datos del partido.</div>
        <?php else : ?>
            <div class="portada-api-prueba__resumen">
                <?php if (!empty($wcCompetition['emblem'])) : ?>
                    <img
                        src="<?php echo htmlspecialchars((string) $wcCompetition['emblem']); ?>"
                        alt="<?php echo htmlspecialchars((string) ($wcCompetition['name'] ?? 'Competición')); ?>"
                        class="portada-api-prueba__emblem"
                        width="72"
                        height="72"
                        loading="lazy">
                <?php endif; ?>
                <div class="portada-api-prueba__resumen-texto">
                    <h3 class="portada-api-prueba__competicion">
                        <?php echo htmlspecialchars((string) ($wcCompetition['name'] ?? 'Copa Mundial')); ?>
                        <?php if (!empty($wcCompetition['code'])) : ?>
                            <span class="portada-api-prueba__codigo">(<?php echo htmlspecialchars((string) $wcCompetition['code']); ?>)</span>
                        <?php endif; ?>
                    </h3>
                    <p class="portada-api-prueba__meta">
                        <?php if (!empty($wcMatch['matchday'])) : ?>
                            Jornada <strong><?php echo (int) $wcMatch['matchday']; ?></strong>
                        <?php endif; ?>
                        <?php if (!empty($wcMatch['stage'])) : ?>
                            · <?php echo htmlspecialchars($wcFase((string) $wcMatch['stage'])); ?>
                        <?php endif; ?>
                        <?php if (!empty($wcMatch['group'])) : ?>
                            · <?php echo htmlspecialchars($wcGrupo((string) $wcMatch['group'])); ?>
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($wcSeason['startDate']) || !empty($wcSeason['endDate'])) : ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="portada-api-prueba__lista">
                <article class="portada-api-prueba__partido">
                    <header class="portada-api-prueba__partido-cabecera">
                        <div class="portada-api-prueba__partido-meta">
                            <?php if (!empty($wcMatch['status'])) : ?>
                                <span class="portada-api-prueba__estado"><?php echo htmlspecialchars($wcEstado((string) $wcMatch['status'])); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($wcMatch['minute'])) : ?>
                                <span class="portada-api-prueba__estado"><?php echo (int) $wcMatch['minute']; ?>'</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($wcArea['flag'])) : ?>
                            <img
                                src="<?php echo htmlspecialchars((string) $wcArea['flag']); ?>"
                                alt="<?php echo htmlspecialchars((string) ($wcArea['name'] ?? 'Área')); ?>"
                                class="portada-api-prueba__bandera"
                                width="28"
                                height="28"
                                loading="lazy">
                        <?php endif; ?>
                    </header>

                    <div class="portada-api-prueba__enfrentamiento">
                        <div class="portada-api-prueba__equipo portada-api-prueba__equipo--local">
                            <?php if (!empty($wcHome['crest'])) : ?>
                                <img
                                    src="<?php echo htmlspecialchars((string) $wcHome['crest']); ?>"
                                    alt=""
                                    class="portada-api-prueba__crest"
                                    width="56"
                                    height="56"
                                    loading="lazy">
                            <?php endif; ?>
                            <span class="portada-api-prueba__nombre"><?php echo htmlspecialchars((string) ($wcHome['name'] ?? 'Local')); ?></span>
                            <?php if (!empty($wcHome['tla'])) : ?>
                                <span class="portada-api-prueba__tla"><?php echo htmlspecialchars((string) $wcHome['tla']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="portada-api-prueba__marcador" aria-label="Marcador">
                            <?php echo htmlspecialchars($wcMarcador($wcMatch)); ?>
                        </div>

                        <div class="portada-api-prueba__equipo portada-api-prueba__equipo--visitante">
                            <?php if (!empty($wcAway['crest'])) : ?>
                                <img
                                    src="<?php echo htmlspecialchars((string) $wcAway['crest']); ?>"
                                    alt=""
                                    class="portada-api-prueba__crest"
                                    width="56"
                                    height="56"
                                    loading="lazy">
                            <?php endif; ?>
                            <span class="portada-api-prueba__nombre"><?php echo htmlspecialchars((string) ($wcAway['name'] ?? 'Visitante')); ?></span>
                            <?php if (!empty($wcAway['tla'])) : ?>
                                <span class="portada-api-prueba__tla"><?php echo htmlspecialchars((string) $wcAway['tla']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <dl class="portada-api-prueba__detalles">
                        <?php if (!empty($wcMatch['venue'])) : ?>
                            <div>
                                <dt>Sede</dt>
                                <dd><?php echo htmlspecialchars((string) $wcMatch['venue']); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($wcMatch['matchday'])) : ?>
                            <div>
                                <dt>Jornada</dt>
                                <dd><?php echo (int) $wcMatch['matchday']; ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($wcMatch['stage'])) : ?>
                            <div>
                                <dt>Fase</dt>
                                <dd><?php echo htmlspecialchars($wcFase((string) $wcMatch['stage'])); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($wcMatch['group'])) : ?>
                            <div>
                                <dt>Grupo</dt>
                                <dd><?php echo htmlspecialchars($wcGrupo((string) $wcMatch['group'])); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($wcMatch['attendance']) && $wcMatch['attendance'] !== null) : ?>
                            <div>
                                <dt>Asistencia</dt>
                                <dd><?php echo number_format((int) $wcMatch['attendance']); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($wcMatch['lastUpdated'])) : ?>
                            <div>
                                <dt>Actualizado</dt>
                                <dd><?php echo htmlspecialchars($wcFormatearFecha((string) $wcMatch['lastUpdated'])); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php
                        $wcArbitroPrincipal = null;
                        foreach ($wcMatch['referees'] ?? [] as $wcReferee) {
                            if (is_array($wcReferee) && ($wcReferee['type'] ?? '') === 'REFEREE') {
                                $wcArbitroPrincipal = $wcReferee;
                                break;
                            }
                        }
                        ?>
                        <?php if ($wcArbitroPrincipal !== null) : ?>
                            <div>
                                <dt>Árbitro principal</dt>
                                <dd>
                                    <?php echo htmlspecialchars((string) ($wcArbitroPrincipal['name'] ?? '—')); ?>
                                    <?php if (!empty($wcArbitroPrincipal['nationality'])) : ?>
                                        (<?php echo htmlspecialchars((string) $wcArbitroPrincipal['nationality']); ?>)
                                    <?php endif; ?>
                                </dd>
                            </div>
                        <?php endif; ?>    
                    </dl>
                    <!--
                <details class="portada-api-prueba__json">
                    <summary>Ver JSON del partido</summary>
                    <pre><?php echo htmlspecialchars(json_encode($wcMatch, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}'); ?></pre>
                </details> -->
                </article>
            </div>
        <?php endif; ?>
    </section>

    <section class="portada-escudos" aria-labelledby="portada-escudos-titulo">
        <h2 id="portada-escudos-titulo" class="portada-escudos__titulo">Selecciones del Mundial 2026</h2>
        <div class="portada-escudos__marquee" aria-hidden="true">
            <div class="portada-escudos__marquee-inner">
                <?php foreach (array_merge($escudos, $escudos) as $e) : ?>
                    <div class="portada-escudos__marquee-item">
                        <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/<?php echo htmlspecialchars($e['file']); ?>.webp" alt="" width="56" height="56" loading="lazy" class="portada-escudos__img">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="portada-escudos__grid contenedor-principal">
            <?php foreach ($escudos as $e) : ?>
                <div class="portada-escudos__item" title="<?php echo htmlspecialchars($e['nombre']); ?>">
                    <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/<?php echo htmlspecialchars($e['file']); ?>.webp" alt="<?php echo htmlspecialchars($e['nombre']); ?>" width="64" height="64" loading="lazy" class="portada-escudos__img">
                    <span class="portada-escudos__nombre"><?php echo htmlspecialchars($e['nombre']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="portada-galeria contenedor-principal" aria-hidden="true">
        <div class="portada-galeria__grid">
            <picture class="portada-galeria__item">
                <source srcset="<?php echo htmlspecialchars($assetUrl); ?>/build/img/mun02.avif" type="image/avif">
                <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/mun02.webp" alt="" loading="lazy">
            </picture>
            <picture class="portada-galeria__item">
                <source srcset="<?php echo htmlspecialchars($assetUrl); ?>/build/img/mun03.avif" type="image/avif">
                <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/mun03.webp" alt="" loading="lazy">
            </picture>
            <picture class="portada-galeria__item">
                <source srcset="<?php echo htmlspecialchars($assetUrl); ?>/build/img/mun04.avif" type="image/avif">
                <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/mun04.webp" alt="" loading="lazy">
            </picture>
        </div>
    </section>

    <section class="portada-info contenedor-principal">
        <h2 class="portada-info__titulo">¿De qué se trata?</h2>
        <div class="portada-info__bloque">
            <p class="portada-info__texto">
                <strong>Mundialito</strong> es un torneo de pronósticos para la Copa Mundial de la FIFA 2026.
                Los usuarios pueden registrarse de forma gratuita y, antes de cada partido,
                indicar el marcador que creen que terminará el encuentro.
            </p>
            <p class="portada-info__texto">
                Según lo que aciertes (resultado exacto, ganador o empate), se te irán sumando puntos.
                Al final del mundial, quien más puntos tenga lidera la tabla y se lleva la gloria.
            </p>
        </div>

        <ul class="portada-pasos">
            <li class="portada-pasos__item">
                <span class="portada-pasos__numero" aria-hidden="true">1</span>
                <span class="portada-pasos__texto">Regístrate y crea tu cuenta</span>
            </li>
            <li class="portada-pasos__item">
                <span class="portada-pasos__numero" aria-hidden="true">2</span>
                <span class="portada-pasos__texto">Pronostica el marcador de cada partido</span>
            </li>
            <li class="portada-pasos__item">
                <span class="portada-pasos__numero" aria-hidden="true">3</span>
                <span class="portada-pasos__texto">Suma puntos por tus aciertos y sube en la tabla</span>
            </li>
        </ul>

        <div class="portada-cta">
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/login" class="btn btn--principal">Iniciar sesión</a>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/registro" class="btn btn--secundario">Crear cuenta</a>
        </div>
    </section>

    <footer class="portada-footer">
        <div class="contenedor-principal">
            <p class="portada-footer__texto">Mundialito — Luis Muñoz Dev - 2026</p>
        </div>
    </footer>
</main>