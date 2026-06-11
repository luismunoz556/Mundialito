<?php
$baseUrl = $baseUrl ?? app_base_url();
$assetUrl = $assetUrl ?? app_asset_url();
$equipoSlug = $equipoSlug ?? 'Argentina';

$equipo = [
    'nombre' => 'Argentina',
    'slug' => $equipoSlug,
    'escudo' => 'argentina-national-team-footballlogos-org',
    'colores' => ['#74ACDF', '#FFFFFF', '#F6B50E'],
    'etiquetas' => ['Campeón del Mundo', 'Mundial 2026', '26 convocados'],
    'intro' => '¡El viaje por la gloria continúa! Con la ilusión intacta, el corazón en la mano y el escudo cargado de historia, presentamos la lista oficial de los guerreros elegidos por Lionel Scaloni para defender nuestros colores en la gran cita mundialista de 2026. Una combinación perfecta de jerarquía, experiencia campeona y la frescura de una juventud hambrienta de gloria.',
    'cierre' => 'No son solo 26 nombres en una lista; es el esfuerzo de millones reflejado en una cancha. Cada pelota dividida, cada grito de gol y cada rincón del país empujando detrás de una misma camiseta. Con el liderazgo de nuestro capitán Lionel Messi y la estrategia de un cuerpo técnico que sabe lo que es hacer historia, este equipo sale a jugar con el orgullo de nuestra bandera. ¡Todos juntos por un nuevo sueño! ¡VAMOS, ARGENTINA!',
    'hero_imagen' => 'Argentina1',
    'galeria' => ['Argentina2', 'Argentina3', 'Argentina4', 'Argentina5'],
];

$pilares = [
    [
        'icono' => '🏆',
        'titulo' => 'ADN campeón',
        'texto' => 'Continúa la base que levantó la copa del mundo y mantiene la mentalidad ganadora en cada convocatoria.',
    ],
    [
        'icono' => '⚡',
        'titulo' => 'Juventud con hambre',
        'texto' => 'Nombres como Enzo, Julián, Barco y Nico Paz aportan ritmo, descaro y proyección al proyecto.',
    ],
    [
        'icono' => '🧤',
        'titulo' => 'Seguridad atrás',
        'texto' => 'Tres arqueros de élite y una zaga con experiencia europea para sostener el equilibio del equipo.',
    ],
    [
        'icono' => '⭐',
        'titulo' => 'Liderazgo Messi',
        'texto' => 'El capitán guía una mezcla perfecta entre referentes históricos y una nueva generación albiceleste.',
    ],
];

$referentes = [
    ['iniciales' => 'LM', 'nombre' => 'Lionel Messi', 'rol' => 'Capitán y referente'],
    ['iniciales' => 'EM', 'nombre' => 'Emiliano Martínez', 'rol' => 'Arquero clave'],
    ['iniciales' => 'LS', 'nombre' => 'Lionel Scaloni', 'rol' => 'Entrenador'],
];

$plantel = [
    [
        'icono' => '🧤',
        'titulo' => 'Arqueros',
        'jugadores' => [
            ['nombre' => 'Emiliano Martínez', 'club' => 'Aston Villa'],
            ['nombre' => 'Gerónimo Rulli', 'club' => 'Olympique de Marsella'],
            ['nombre' => 'Juan Musso', 'club' => 'Atlético de Madrid'],
        ],
    ],
    [
        'icono' => '🛡️',
        'titulo' => 'Defensores',
        'jugadores' => [
            ['nombre' => 'Cristian Romero', 'club' => 'Tottenham Hotspur'],
            ['nombre' => 'Lisandro Martínez', 'club' => 'Manchester United'],
            ['nombre' => 'Nicolás Otamendi', 'club' => 'S.L. Benfica'],
            ['nombre' => 'Facundo Medina', 'club' => 'Olympique de Marsella'],
            ['nombre' => 'Nicolás Tagliafico', 'club' => 'Olympique Lyonnais'],
            ['nombre' => 'Nahuel Molina', 'club' => 'Atlético de Madrid'],
            ['nombre' => 'Gonzalo Montiel', 'club' => 'River Plate'],
        ],
    ],
    [
        'icono' => '⚙️',
        'titulo' => 'Mediocampistas',
        'jugadores' => [
            ['nombre' => 'Rodrigo De Paul', 'club' => 'Inter Miami'],
            ['nombre' => 'Alexis Mac Allister', 'club' => 'Liverpool'],
            ['nombre' => 'Enzo Fernández', 'club' => 'Chelsea'],
            ['nombre' => 'Leandro Paredes', 'club' => 'Boca Juniors'],
            ['nombre' => 'Giovani Lo Celso', 'club' => 'Real Betis'],
            ['nombre' => 'Exequiel Palacios', 'club' => 'Bayer Leverkusen'],
            ['nombre' => 'Valentín Barco', 'club' => 'RC Strasbourg'],
        ],
    ],
    [
        'icono' => '⚡',
        'titulo' => 'Delanteros y atacantes',
        'jugadores' => [
            ['nombre' => 'Lionel Messi', 'club' => 'Inter Miami', 'destacado' => 'Capitán'],
            ['nombre' => 'Julián Álvarez', 'club' => 'Atlético de Madrid'],
            ['nombre' => 'Lautaro Martínez', 'club' => 'Inter de Milán'],
            ['nombre' => 'Nicolás González', 'club' => 'Juventus'],
            ['nombre' => 'Thiago Almada', 'club' => 'Atlético de Madrid'],
            ['nombre' => 'Nico Paz', 'club' => 'Como 1907'],
            ['nombre' => 'Giuliano Simeone', 'club' => 'Atlético de Madrid'],
            ['nombre' => 'José Manuel López', 'club' => 'SE Palmeiras'],
        ],
    ],
];

$imgDir = __DIR__ . '/../../../public/build/img/';
$urlImagenEquipo = static function (string $nombre) use ($assetUrl, $imgDir): ?string {
    foreach (['webp', 'avif', 'jpg', 'png'] as $ext) {
        if (is_file($imgDir . $nombre . '.' . $ext)) {
            return rtrim($assetUrl, '/') . '/build/img/' . $nombre . '.' . $ext;
        }
    }
    return null;
};

$heroImagen = $urlImagenEquipo($equipo['hero_imagen']) ?? $urlImagenEquipo('Argentina2');
$galeria = array_values(array_filter(array_map($urlImagenEquipo, $equipo['galeria'] ?? [])));
$totalConvocados = array_sum(array_map(static fn ($bloque) => count($bloque['jugadores']), $plantel));
?>
<main
    class="portada-mundialito equipo-ficha"
    style="--equipo-color-1: <?php echo s($equipo['colores'][0]); ?>; --equipo-color-2: <?php echo s($equipo['colores'][1]); ?>; --equipo-color-3: <?php echo s($equipo['colores'][2]); ?>;"
>
    <header class="portada-header">
        <div class="portada-header__contenedor contenedor-principal">
            <a href="<?php echo s($baseUrl); ?>/" class="portada-header__logo" aria-label="Mundialito inicio">
                <img src="<?php echo s($assetUrl); ?>/build/img/Mundialito_New.webp" alt="" class="portada-header__logo-img">
                <span class="portada-header__logo-texto">Mundialito</span>
            </a>
            <div class="contenedor_enlaces">
                <a href="<?php echo s($baseUrl); ?>/#portada-escudos-titulo" class="portada-header__btn btn_enlaces">Selecciones</a>
                <a href="<?php echo s($baseUrl); ?>/lista" class="portada-header__btn btn_enlaces">Ranking</a>
                <a href="<?php echo s($baseUrl); ?>/login" class="portada-header__btn btn_enlaces">Iniciar sesión</a>
            </div>
        </div>
    </header>

    <section class="equipo-ficha__hero" aria-labelledby="equipo-ficha-titulo">
        <?php if ($heroImagen) : ?>
        <div class="equipo-ficha__hero-media" aria-hidden="true">
            <img src="<?php echo s($heroImagen); ?>" alt="" class="equipo-ficha__hero-img" loading="eager">
            <div class="equipo-ficha__hero-overlay"></div>
        </div>
        <?php endif; ?>

        <div class="equipo-ficha__hero-contenido contenedor-principal">
            <a href="<?php echo s($baseUrl); ?>/" class="equipo-ficha__volver">← Volver a selecciones</a>
            <div class="equipo-ficha__hero-grid">
                <div class="equipo-ficha__identidad">
                    <img
                        src="<?php echo s($assetUrl); ?>/build/img/<?php echo s($equipo['escudo']); ?>.webp"
                        alt="Escudo de <?php echo s($equipo['nombre']); ?>"
                        class="equipo-ficha__escudo"
                        width="120"
                        height="120"
                        loading="eager"
                    >
                    <div>
                        <p class="equipo-ficha__pretitulo">Ficha oficial</p>
                        <h1 id="equipo-ficha-titulo" class="equipo-ficha__titulo"><?php echo s($equipo['nombre']); ?></h1>
                        <div class="equipo-ficha__chips">
                            <?php foreach ($equipo['etiquetas'] as $etiqueta) : ?>
                            <span class="equipo-ficha__chip"><?php echo s($etiqueta); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="equipo-ficha__stats">
                    <article class="equipo-ficha__stat">
                        <span class="equipo-ficha__stat-num"><?php echo (int) $totalConvocados; ?></span>
                        <span class="equipo-ficha__stat-label">Convocados</span>
                    </article>
                    <article class="equipo-ficha__stat">
                        <span class="equipo-ficha__stat-num">4</span>
                        <span class="equipo-ficha__stat-label">Bloques</span>
                    </article>
                    <article class="equipo-ficha__stat">
                        <span class="equipo-ficha__stat-num">2026</span>
                        <span class="equipo-ficha__stat-label">Mundial</span>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="equipo-ficha__intro contenedor-principal">
        <div class="equipo-ficha__intro-caja">
            <p class="equipo-ficha__intro-texto"><?php echo s($equipo['intro']); ?></p>
        </div>
    </section>

    <section class="equipo-ficha__franja" aria-hidden="true">
        <span class="equipo-ficha__franja-celeste"></span>
        <span class="equipo-ficha__franja-blanco"></span>
        <span class="equipo-ficha__franja-celeste"></span>
    </section>

    <section class="equipo-ficha__pilares contenedor-principal" aria-labelledby="equipo-ficha-pilares-titulo">
        <header class="equipo-ficha__pilares-cabecera">
            <h2 id="equipo-ficha-pilares-titulo" class="equipo-ficha__seccion-titulo">Lo que define a esta selección</h2>
            <p class="equipo-ficha__seccion-subtitulo">Cuatro claves del plantel que Scaloni lleva al Mundial 2026.</p>
        </header>
        <div class="equipo-ficha__pilares-grid">
            <?php foreach ($pilares as $i => $pilar) : ?>
            <article class="equipo-ficha__pilar equipo-ficha__pilar--<?php echo (int) ($i + 1); ?>">
                <span class="equipo-ficha__pilar-num" aria-hidden="true"><?php echo str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                <span class="equipo-ficha__pilar-icono" aria-hidden="true"><?php echo $pilar['icono']; ?></span>
                <h3 class="equipo-ficha__pilar-titulo"><?php echo s($pilar['titulo']); ?></h3>
                <p class="equipo-ficha__pilar-texto"><?php echo s($pilar['texto']); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if (!empty($galeria)) : ?>
    <section class="equipo-ficha__tira contenedor-principal" aria-label="Galería visual de <?php echo s($equipo['nombre']); ?>">
        <div class="equipo-ficha__tira-scroll">
            <?php foreach ($galeria as $i => $src) : ?>
            <figure class="equipo-ficha__tira-item">
                <img src="<?php echo s($src); ?>" alt="<?php echo s($equipo['nombre']); ?> — imagen <?php echo (int) ($i + 2); ?>" loading="lazy">
            </figure>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="equipo-ficha__referentes contenedor-principal" aria-labelledby="equipo-ficha-referentes-titulo">
        <h2 id="equipo-ficha-referentes-titulo" class="equipo-ficha__seccion-titulo">Referentes del grupo</h2>
        <div class="equipo-ficha__referentes-grid">
            <?php foreach ($referentes as $referente) : ?>
            <article class="equipo-ficha__referente">
                <span class="equipo-ficha__referente-iniciales" aria-hidden="true"><?php echo s($referente['iniciales']); ?></span>
                <div>
                    <h3 class="equipo-ficha__referente-nombre"><?php echo s($referente['nombre']); ?></h3>
                    <p class="equipo-ficha__referente-rol"><?php echo s($referente['rol']); ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="equipo-ficha__plantel contenedor-principal" aria-labelledby="equipo-ficha-plantel-titulo">
        <header class="equipo-ficha__plantel-cabecera">
            <h2 id="equipo-ficha-plantel-titulo" class="equipo-ficha__seccion-titulo">Nómina oficial de convocados</h2>
            <p class="equipo-ficha__seccion-subtitulo">Lista completa organizada por posición para el Mundial 2026.</p>
        </header>

        <div class="equipo-ficha__bloques">
            <?php foreach ($plantel as $bloque) : ?>
            <article class="equipo-ficha__bloque">
                <header class="equipo-ficha__bloque-cabecera">
                    <span class="equipo-ficha__bloque-icono" aria-hidden="true"><?php echo $bloque['icono']; ?></span>
                    <h3 class="equipo-ficha__bloque-titulo"><?php echo s($bloque['titulo']); ?></h3>
                    <span class="equipo-ficha__bloque-total"><?php echo count($bloque['jugadores']); ?></span>
                </header>
                <ul class="equipo-ficha__jugadores">
                    <?php foreach ($bloque['jugadores'] as $jugador) : ?>
                    <li class="equipo-ficha__jugador<?php echo !empty($jugador['destacado']) ? ' equipo-ficha__jugador--destacado' : ''; ?>">
                        <div class="equipo-ficha__jugador-info">
                            <span class="equipo-ficha__jugador-nombre"><?php echo s($jugador['nombre']); ?></span>
                            <span class="equipo-ficha__jugador-club"><?php echo s($jugador['club']); ?></span>
                        </div>
                        <?php if (!empty($jugador['destacado'])) : ?>
                        <span class="equipo-ficha__jugador-badge"><?php echo s($jugador['destacado']); ?></span>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="equipo-ficha__cierre contenedor-principal">
        <blockquote class="equipo-ficha__cierre-texto">
            <?php echo s($equipo['cierre']); ?>
        </blockquote>
    </section>

    <footer class="portada-footer">
        <div class="contenedor-principal">
            <p class="portada-footer__texto">Mundialito — Luis Muñoz Dev - 2026</p>
        </div>
    </footer>
</main>
