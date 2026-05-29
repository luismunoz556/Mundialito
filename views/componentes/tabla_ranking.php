<?php
/**
 * Ranking fantasy: podio + tabla enriquecida.
 * Variable requerida: $participantes (array desde PointsUsers::tablaGeneral)
 */
$participantes = $participantes ?? [];
$top3 = array_slice($participantes, 0, 3);
$medallas = ['🥇', '🥈', '🥉'];
$clasesPodio = ['ranking-podio__card--oro', 'ranking-podio__card--plata', 'ranking-podio__card--bronce'];
?>
<div class="ranking-fantasy">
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
    <div class="ranking-tabla__wrap">
        <table class="ranking-tabla">
            <thead>
                <tr>
                    <th class="ranking-tabla__th ranking-tabla__th--pos" scope="col">#</th>
                    <th class="ranking-tabla__th ranking-tabla__th--usuario" scope="col">Usuario</th>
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
                <tr class="ranking-tabla__fila<?php echo $posicion <= 3 ? ' ranking-tabla__fila--top' : ''; ?>">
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
</div>
