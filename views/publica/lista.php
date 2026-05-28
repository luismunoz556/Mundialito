<?php
$baseUrl = $baseUrl ?? '';
$participantes = $participantes ?? [];
?>
<main class="portada-mundialito">
    <header class="portada-header">
        <div class="portada-header__contenedor contenedor-principal">
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="portada-header__logo" aria-label="Mundialito inicio">
                <img src="<?php echo htmlspecialchars($baseUrl); ?>/build/img/Mundialito_New.webp" alt="" class="portada-header__logo-img">
                <span class="portada-header__logo-texto">Mundialito</span>
            </a>
            <div class="contenedor_enlaces">
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/lista" class="portada-header__btn btn_enlaces">Lista Participantes</a>
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/login" class="portada-header__btn btn_enlaces">Iniciar sesión</a>
            </div>
        </div>
    </header>

    <section class="lista-participantes contenedor-principal">
        <h1 class="lista-participantes__titulo">Lista de participantes</h1>
        <p class="lista-participantes__subtitulo">Tabla de posiciones del torneo de pronósticos.</p>

        <?php if (!empty($participantes)) : ?>
        <div class="lista-participantes__tabla-wrap">
            <table class="lista-participantes__tabla">
                <thead>
                    <tr>
                        <th class="lista-participantes__th lista-participantes__th--pos">#</th>
                        <th class="lista-participantes__th">Nombre</th>
                        <th class="lista-participantes__th lista-participantes__th--puntos">Puntos</th>
                        <th class="lista-participantes__th">Movimiento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participantes as $index => $p) : ?>
                    <?php
                    $posicion = isset($p['posicion']) && (int) $p['posicion'] > 0 ? (int) $p['posicion'] : $index + 1;
                    $movimiento = $p['movimiento'] ?? 'igual';
                    $movimientoTexto = 'Se mantiene';
                    if ($movimiento === 'subio') {
                        $movimientoTexto = 'Subió';
                    } elseif ($movimiento === 'bajo') {
                        $movimientoTexto = 'Bajó';
                    }
                    ?>
                    <tr class="lista-participantes__fila">
                        <td class="lista-participantes__td lista-participantes__td--pos"><?php echo $posicion; ?></td>
                        <td class="lista-participantes__td"><?php echo htmlspecialchars($p['nombre']); ?></td>
                        <td class="lista-participantes__td lista-participantes__td--puntos"><?php echo (int) $p['puntos']; ?></td>
                        <td class="lista-participantes__td">
                            <?php if ($movimiento === 'subio') : ?>
                                <span class="lista-participantes__movimiento lista-participantes__movimiento--sube" aria-label="Subió">
                                    <span class="lista-participantes__movimiento-ico" aria-hidden="true">↑</span>
                                    <?php echo $movimientoTexto; ?>
                                </span>
                            <?php elseif ($movimiento === 'bajo') : ?>
                                <span class="lista-participantes__movimiento lista-participantes__movimiento--baja" aria-label="Bajó">
                                    <span class="lista-participantes__movimiento-ico" aria-hidden="true">↓</span>
                                    <?php echo $movimientoTexto; ?>
                                </span>
                            <?php else : ?>
                                <span class="lista-participantes__movimiento lista-participantes__movimiento--igual" aria-label="Se mantiene">
                                    <span class="lista-participantes__movimiento-ico" aria-hidden="true">=</span>
                                    <?php echo $movimientoTexto; ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else : ?>
        <p class="lista-participantes__vacio">Aún no hay participantes registrados.</p>
        <?php endif; ?>
    </section>

    <footer class="portada-footer">
        <div class="contenedor-principal">
            <p class="portada-footer__texto">Mundialito — Luis Muñoz Dev - 2026</p>
        </div>
    </footer>
</main>
