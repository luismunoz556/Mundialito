<?php

$participantes = $participantes ?? [];
$top3 = array_slice($participantes, 0, 3);
$medallas = ['🥇', '🥈', '🥉'];
$clasesPodio = ['ranking-podio__card--oro', 'ranking-podio__card--plata', 'ranking-podio__card--bronce'];
$baseUrl = $baseUrl ?? app_base_url();
$assetUrl = $assetUrl ?? app_asset_url();
$jornadaDisponible = \Model\Matches::jornadaDisponibleActual();
$detalleHabilitado = $jornadaDisponible !== null;
?>
<div
    class="ranking-fantasy"
    data-ranking-api="<?php echo s($baseUrl); ?>/ranking_detalle_usuario"
    data-ranking-detalle-habilitado="<?php echo $detalleHabilitado ? '1' : '0'; ?>"
    <?php if ($jornadaDisponible !== null) : ?>
    data-jornada-actual="<?php echo s((string) $jornadaDisponible); ?>"
    <?php endif; ?>
>
    <div class="ranking-fantasy__fondo" aria-hidden="true">
        <video
            class="ranking-fantasy__video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
        >
            <source src="<?php echo s($assetUrl); ?>/build/img/vBack.mp4" type="video/mp4">
        </video>
        <div class="ranking-fantasy__overlay"></div>
    </div>

    <div class="ranking-fantasy__contenido">
    <?php if (!empty($top3)) : ?>
    <div class="ranking-podio" aria-label="Top 3 del torneo">
        <?php foreach ($top3 as $i => $p) : ?>
        <article class="ranking-podio__card <?php echo s($clasesPodio[$i] ?? ''); ?>">
            <span class="ranking-podio__medalla" aria-hidden="true"><?php echo $medallas[$i]; ?></span>
            <p class="ranking-podio__nombre"><?php echo s($p['nombre']); ?></p>
            <p class="ranking-podio__puntos"><?php echo (int) $p['puntos']; ?> <span>pts</span></p>
            <p class="ranking-podio__meta">
                <?php echo (int) ($p['aciertos'] ?? 0); ?> aciertos
                · <?php echo (int) ($p['efectividad'] ?? 0); ?>%
            </p>
            <?php if (!empty($p['actividad'])) : ?>
            <p class="ranking-podio__actividad"><?php echo s($p['actividad']); ?></p>
            <?php endif; ?>
            <?php if ((int) ($p['diff_lider'] ?? 0) === 0 && $i === 0) : ?>
            <span class="ranking-podio__lider">Líder del torneo</span>
            <?php elseif ((int) ($p['diff_lider'] ?? 0) > 0) : ?>
            <span class="ranking-podio__diff">A <?php echo (int) $p['diff_lider']; ?> pts del líder</span>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($participantes)) : ?>
    <p class="ranking-tabla__ayuda">
        <?php if ($detalleHabilitado) : ?>
        Haz clic en un participante para ver sus pronósticos una vez cerrado el plazo de registro.
        <?php else : ?>
        Los pronósticos serán visibles cuando cierre el plazo de registro (1 h antes de cada partido).
        <?php endif; ?>
    </p>
    <div class="ranking-tabla__wrap">
        <table class="ranking-tabla">
            <thead>
                <tr>
                    <th class="ranking-tabla__th ranking-tabla__th--pos" scope="col">#</th>
                    <th class="ranking-tabla__th ranking-tabla__th--usuario" scope="col">Participante</th>
                    <th class="ranking-tabla__th ranking-tabla__th--num" scope="col">Pts</th>
                    <th class="ranking-tabla__th ranking-tabla__th--num" scope="col">Aciertos</th>
                    <th class="ranking-tabla__th ranking-tabla__th--efect" scope="col">Efectividad</th>
                    <th class="ranking-tabla__th ranking-tabla__th--mov" scope="col">Movimiento</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participantes as $index => $p) : ?>
                <?php
                $posicion = (int) ($p['posicion'] ?? 0) > 0 ? (int) $p['posicion'] : $index + 1;
                $movTipo = $p['movimiento'] ?? 'igual';
                $movTexto = $p['movimiento_corto'] ?? ($p['movimiento_texto'] ?? '➖');
                $efectividad = (int) ($p['efectividad'] ?? 0);
                $progreso = (int) ($p['progreso_lider'] ?? 0);
                $diffLider = (int) ($p['diff_lider'] ?? 0);
                ?>
                <tr
                    class="ranking-tabla__fila<?php echo $detalleHabilitado ? ' ranking-tabla__fila--clic' : ''; ?><?php echo $posicion <= 3 ? ' ranking-tabla__fila--'.$posicion : ''; ?>"
                    data-user-id="<?php echo (int) ($p['id_user'] ?? 0); ?>"
                    data-user-nombre="<?php echo s($p['nombre'] ?? ''); ?>"
                    <?php if ($detalleHabilitado) : ?>
                    tabindex="0"
                    role="button"
                    aria-label="Ver pronósticos de <?php echo s($p['nombre'] ?? ''); ?>"
                    <?php endif; ?>
                >
                    <td class="ranking-tabla__td ranking-tabla__td--pos"><?php echo $posicion; ?></td>
                    <td class="ranking-tabla__td ranking-tabla__td--usuario">
                        <span class="ranking-tabla__nombre"><?php echo s($p['nombre']); ?></span>
                        <?php if (!empty($p['actividad'])) : ?>
                        <span class="ranking-tabla__actividad"><?php echo s($p['actividad']); ?></span>
                        <?php endif; ?>
                        <?php if ($diffLider > 0) : ?>
                        <span class="ranking-tabla__diff-lider">A <?php echo $diffLider; ?> pts del líder</span>
                        <?php elseif ($posicion === 1 && $diffLider === 0) : ?>
                        <span class="ranking-tabla__diff-lider ranking-tabla__diff-lider--lider">Líder</span>
                        <?php endif; ?>
                    </td>
                    <td class="ranking-tabla__td ranking-tabla__td--num ranking-tabla__td--pts"><?php echo (int) $p['puntos']; ?></td>
                    <td class="ranking-tabla__td ranking-tabla__td--num"><?php echo (int) ($p['aciertos'] ?? 0); ?></td>
                    <td class="ranking-tabla__td ranking-tabla__td--efect">
                        <span class="ranking-tabla__pct"><?php echo $efectividad; ?>%</span>
                        <span class="ranking-progreso" role="presentation" aria-hidden="true">
                            <span class="ranking-progreso__barra" style="width: <?php echo $progreso; ?>%"></span>
                        </span>
                        <span class="visually-hidden"><?php echo $progreso; ?>% del puntaje del líder</span>
                    </td>
                    <td class="ranking-tabla__td ranking-tabla__td--mov">
                        <span class="ranking-tabla__mov ranking-tabla__mov--<?php echo s($movTipo); ?>">
                            <?php echo s($movTexto); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else : ?>
    <p class="ranking-tabla__vacio">Aún no hay participantes en la tabla.</p>
    <?php endif; ?>

    <div class="ranking-detalle" id="ranking-detalle" hidden>
        <div class="ranking-detalle__backdrop" data-ranking-cerrar></div>
        <section
            class="ranking-detalle__panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="ranking-detalle-titulo"
        >
            <header class="ranking-detalle__cabecera">
                <div>
                    <p class="ranking-detalle__etiqueta">Pronósticos revelados</p>
                    <h3 class="ranking-detalle__titulo" id="ranking-detalle-titulo">Pronósticos del participante</h3>
                    <p class="ranking-detalle__subtitulo" data-ranking-subtitulo></p>
                </div>
                <button type="button" class="ranking-detalle__cerrar" data-ranking-cerrar aria-label="Cerrar detalle">
                    ×
                </button>
            </header>
            <div class="ranking-detalle__contenido" data-ranking-contenido>
                <p class="ranking-detalle__cargando">Cargando pronósticos…</p>
            </div>
        </section>
    </div>
    </div>
</div>
