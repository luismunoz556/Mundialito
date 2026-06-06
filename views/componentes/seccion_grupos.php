<?php

$grupos = $grupos ?? [];
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
$modoNav = $modoNav ?? 'tabs';
$idSeccion = $idSeccion ?? 'grupos';
$tituloSeccion = $tituloSeccion ?? 'Grupos del Mundial 2026';
$introSeccion = $introSeccion ?? 'Consulta la tabla de posiciones de cada grupo. Elige una letra para ver equipos, puntos y goles.';
$claseExtra = $claseExtra ?? '';
$decorativasGrupos = ['mun01', 'mun02', 'balon_mundial', 'mun04', 'mun03'];
$claseSeccion = trim('portada-grupos ' . $claseExtra);
$navCards = $modoNav === 'cards';
?>
<section class="<?php echo s($claseSeccion); ?>" id="<?php echo s($idSeccion); ?>" aria-labelledby="<?php echo s($idSeccion); ?>-titulo">
    <h2 id="<?php echo s($idSeccion); ?>-titulo" class="portada-grupos__titulo"><?php echo s($tituloSeccion); ?></h2>
    <p class="portada-grupos__intro"><?php echo s($introSeccion); ?></p>

    <?php if ($grupos !== []) : ?>
    <?php if ($navCards) : ?>
    <nav class="panel-grupos__nav" aria-label="Seleccionar grupo">
        <?php $primerGrupo = true; ?>
        <?php foreach ($grupos as $grupo) : ?>
        <?php $imgCard = $grupo['imagen'] ?? ('Grupo' . ($grupo['letra'] ?? 'A')); ?>
        <button
            type="button"
            class="panel-grupos__card<?php echo $primerGrupo ? ' panel-grupos__card--activo' : ''; ?>"
            data-grupo-id="<?php echo (int) $grupo['id']; ?>"
            aria-selected="<?php echo $primerGrupo ? 'true' : 'false'; ?>"
            aria-controls="grupo-panel-<?php echo (int) $grupo['id']; ?>"
        >
            <span class="panel-grupos__card-media">
                <picture>
                    <source srcset="<?php echo s($assetUrl); ?>/build/img/<?php echo s($imgCard); ?>.avif" type="image/avif">
                    <img
                        src="<?php echo s($assetUrl); ?>/build/img/<?php echo s($imgCard); ?>.webp"
                        alt=""
                        class="panel-grupos__card-img"
                        loading="lazy"
                    >
                </picture>
                <span class="panel-grupos__card-overlay" aria-hidden="true"></span>
                <span class="panel-grupos__card-letra">Grupo <?php echo s($grupo['letra']); ?></span>
            </span>
        </button>
        <?php $primerGrupo = false; ?>
        <?php endforeach; ?>
    </nav>
    <?php else : ?>
    <nav class="portada-grupos__nav" aria-label="Seleccionar grupo">
        <?php $primerGrupo = true; ?>
        <?php foreach ($grupos as $grupo) : ?>
        <button
            type="button"
            class="portada-grupos__nav-btn<?php echo $primerGrupo ? ' portada-grupos__nav-btn--activo' : ''; ?>"
            data-grupo-id="<?php echo (int) $grupo['id']; ?>"
            aria-selected="<?php echo $primerGrupo ? 'true' : 'false'; ?>"
            aria-controls="grupo-panel-<?php echo (int) $grupo['id']; ?>"
        >
            <?php echo s($grupo['letra']); ?>
        </button>
        <?php $primerGrupo = false; ?>
        <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <div class="portada-grupos__paneles">
        <?php $primerPanel = true; ?>
        <?php foreach ($grupos as $idx => $grupo) : ?>
        <?php
        $idGrupo = (int) $grupo['id'];
        $imgGrupo = $grupo['imagen'] ?? ('Grupo' . ($grupo['letra'] ?? 'A'));
        $imgDeco = $decorativasGrupos[$idx % count($decorativasGrupos)];
        ?>
        <article
            id="grupo-panel-<?php echo $idGrupo; ?>"
            class="portada-grupos__panel<?php echo $primerPanel ? ' portada-grupos__panel--activo' : ''; ?>"
            data-grupo-id="<?php echo $idGrupo; ?>"
            role="tabpanel"
            <?php echo $primerPanel ? '' : ' hidden'; ?>
        >
            <div class="portada-grupos__cabecera">
                <div class="portada-grupos__hero">
                    <picture class="portada-grupos__hero-media">
                        <source srcset="<?php echo s($assetUrl); ?>/build/img/<?php echo s($imgGrupo); ?>.avif" type="image/avif">
                        <img
                            src="<?php echo s($assetUrl); ?>/build/img/<?php echo s($imgGrupo); ?>.webp"
                            alt=""
                            class="portada-grupos__hero-img"
                            loading="lazy"
                        >
                    </picture>
                    <div class="portada-grupos__hero-overlay" aria-hidden="true"></div>
                    <div class="portada-grupos__hero-brillo" aria-hidden="true"></div>
                    <div class="portada-grupos__hero-contenido">
                        <span class="portada-grupos__hero-badge">Grupo <?php echo s($grupo['letra']); ?></span>
                        <h3 class="portada-grupos__nombre"><?php echo s($grupo['nombre']); ?></h3>
                        <p class="portada-grupos__letra">Tabla de posiciones</p>
                    </div>
                    <div class="portada-grupos__hero-deco" aria-hidden="true">
                        <img
                            src="<?php echo s($assetUrl); ?>/build/img/<?php echo s($imgDeco); ?>.webp"
                            alt=""
                            class="portada-grupos__hero-deco-img"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>

            <?php if (!empty($grupo['filas'])) : ?>
            <div class="portada-grupos__tabla-wrap">
                <table class="portada-grupos__tabla">
                    <thead>
                        <tr>
                            <th class="portada-grupos__th portada-grupos__th--pos" scope="col">#</th>
                            <th class="portada-grupos__th portada-grupos__th--equipo" scope="col">Selección</th>
                            <th class="portada-grupos__th" scope="col">GF</th>
                            <th class="portada-grupos__th" scope="col">GC</th>
                            <th class="portada-grupos__th" scope="col">DG</th>
                            <th class="portada-grupos__th portada-grupos__th--pts" scope="col">Pts</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grupo['filas'] as $i => $fila) : ?>
                        <?php
                        $pos = (int) ($fila['position'] ?? 0) > 0 ? (int) $fila['position'] : $i + 1;
                        $nombreEquipo = (string) ($fila['nombre'] ?? '');
                        $srcEscudo = url_escudo_seleccion($assetUrl, $nombreEquipo, $fila['logo'] ?? '');
                        ?>
                        <tr class="portada-grupos__fila">
                            <td class="portada-grupos__td portada-grupos__td--pos"><?php echo $pos; ?></td>
                            <td class="portada-grupos__td portada-grupos__td--equipo">
                                <div class="portada-grupos__equipo">
                                    <?php if ($srcEscudo) : ?>
                                    <span class="portada-grupos__escudo-wrap" title="<?php echo s($nombreEquipo); ?>">
                                        <img
                                            src="<?php echo s($srcEscudo); ?>"
                                            alt="<?php echo s($nombreEquipo); ?>"
                                            width="56"
                                            height="56"
                                            loading="lazy"
                                            class="portada-escudos__img portada-grupos__escudo"
                                        >
                                    </span>
                                    <?php endif; ?>
                                    <span class="portada-grupos__equipo-nombre"><?php echo s($nombreEquipo); ?></span>
                                </div>
                            </td>
                            <td class="portada-grupos__td"><?php echo (int) ($fila['gf'] ?? 0); ?></td>
                            <td class="portada-grupos__td"><?php echo (int) ($fila['gc'] ?? 0); ?></td>
                            <td class="portada-grupos__td"><?php echo (int) ($fila['gd'] ?? 0); ?></td>
                            <td class="portada-grupos__td portada-grupos__td--pts"><?php echo (int) ($fila['points'] ?? 0); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else : ?>
            <p class="portada-grupos__vacio">Aún no hay equipos registrados en este grupo.</p>
            <?php endif; ?>
        </article>
        <?php $primerPanel = false; ?>
        <?php endforeach; ?>
    </div>
    <?php else : ?>
    <p class="portada-grupos__vacio portada-grupos__vacio--general">Las tablas de grupos se publicarán pronto.</p>
    <?php endif; ?>
</section>
<?php if ($grupos !== []) : ?>
<script>
(function () {
    const seccion = document.getElementById(<?php echo json_encode($idSeccion); ?>);
    if (!seccion) return;
    const botones = seccion.querySelectorAll('[data-grupo-id][aria-controls]');
    const paneles = seccion.querySelectorAll('.portada-grupos__panel');
    const claseActivoBtn = <?php echo json_encode($navCards ? 'panel-grupos__card--activo' : 'portada-grupos__nav-btn--activo'); ?>;
    const selectorBtn = <?php echo json_encode($navCards ? '.panel-grupos__card' : '.portada-grupos__nav-btn'); ?>;

    function activar(id) {
        seccion.querySelectorAll(selectorBtn).forEach(function (btn) {
            const activo = btn.getAttribute('data-grupo-id') === String(id);
            btn.classList.toggle(claseActivoBtn, activo);
            btn.setAttribute('aria-selected', activo ? 'true' : 'false');
        });
        paneles.forEach(function (panel) {
            const activo = panel.getAttribute('data-grupo-id') === String(id);
            panel.classList.toggle('portada-grupos__panel--activo', activo);
            panel.hidden = !activo;
        });
    }

    botones.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activar(btn.getAttribute('data-grupo-id'));
        });
    });
})();
</script>
<?php endif; ?>
