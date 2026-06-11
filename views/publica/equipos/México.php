<?php
$baseUrl = $baseUrl ?? app_base_url();
$assetUrl = $assetUrl ?? app_asset_url();
$equipoSlug = $equipoSlug ?? 'México';

$equipo = [
    'nombre' => 'México',
    'slug' => $equipoSlug,
    'escudo' => 'mexico-national-team-footballlogos-org',
    'colores' => ['#006847', '#FFFFFF', '#CE1126'],
    'etiquetas' => ['Anfitrión 2026', 'Selección Mexicana', '26 convocados'],
    'intro' => '¡Hagamos vibrar nuestra tierra! Con el orgullo de jugar ante nuestra gente, la mística eterna del Estadio Azteca y el respaldo de más de 130 millones de corazones, presentamos la lista oficial de los 26 guerreros elegidos por Javier Aguirre para defender la camiseta verde en la gran cita mundialista de 2026. Este grupo representa una amalgama histórica: la experiencia de leyendas que disputan su sexta Copa del Mundo junto a una generación de jóvenes irreverentes listos para demostrar la garra, el carácter y la resiliencia del fútbol mexicano ante los ojos del planeta.',
    'cierre' => 'El Azteca, Guadalajara y Monterrey no solo van a albergar partidos; van a ser testigos de nuestra entrega. Estos 26 soldados no juegan solos: llevan consigo el sudor, la pasión y el grito de gol de todo un país que sabe lo que es hacer vibrar al mundo entero. Con la experiencia de nuestros líderes, el desparpajo de nuestros jóvenes y el orden táctico de nuestro cuerpo técnico, salimos a jugar el torneo más importante de nuestras vidas. ¡La casa se respeta y el suelo se defiende! ¡VAMOS, MÉXICO! ¡VIVA MÉXICO!',
    'hero_imagen' => 'MexicoI1',
    'galeria' => ['MexicoI2', 'MexicoI3'],
    'galeria_fondo' => 'MexicoI4',
];

$pilares = [
    [
        'icono' => '🏟️',
        'titulo' => 'Mística en casa',
        'texto' => 'Jugar el Mundial en México convierte al Azteca y a cada sede en un escenario cargado de historia y pasión.',
    ],
    [
        'icono' => '🛡️',
        'titulo' => 'Experiencia histórica',
        'texto' => 'Referentes con varios mundiales aportan madurez, liderazgo y el know-how de competir ante las mejores selecciones.',
    ],
    [
        'icono' => '🔥',
        'titulo' => 'Garra y juventud',
        'texto' => 'Un bloque joven irreverente se suma a la experiencia para defender el carácter y la identidad del fútbol mexicano.',
    ],
    [
        'icono' => '🎯',
        'titulo' => 'Orden Aguirre',
        'texto' => 'Disciplina táctica, intensidad y unión de grupo bajo un entrenador que conoce la exigencia de un torneo en casa.',
    ],
];

$referentes = [
    ['iniciales' => 'GO', 'nombre' => 'Guillermo Ochoa', 'rol' => 'Histórico guardameta'],
    ['iniciales' => 'EA', 'nombre' => 'Edson Álvarez', 'rol' => 'Referente defensivo'],
    ['iniciales' => 'JA', 'nombre' => 'Javier Aguirre', 'rol' => 'Entrenador'],
];

$plantel = [
    [
        'icono' => '🧤',
        'titulo' => 'Porteros',
        'jugadores' => [
            ['nombre' => 'Guillermo Ochoa', 'club' => 'AEL Limassol', 'destacado' => '6° Mundial'],
            ['nombre' => 'Raúl Rangel', 'club' => 'C.D. Guadalajara'],
            ['nombre' => 'Carlos Acevedo', 'club' => 'Santos Laguna'],
        ],
    ],
    [
        'icono' => '🛡️',
        'titulo' => 'Defensores',
        'jugadores' => [
            ['nombre' => 'Edson Álvarez', 'club' => 'West Ham United F.C.'],
            ['nombre' => 'César Montes', 'club' => 'FC Lokomotiv Moscow'],
            ['nombre' => 'Johan Vásquez', 'club' => 'Genoa CFC'],
            ['nombre' => 'Jesús Gallardo', 'club' => 'Deportivo Toluca F.C.'],
            ['nombre' => 'Jorge Sánchez', 'club' => 'PAOK FC'],
            ['nombre' => 'Israel Reyes', 'club' => 'Club América'],
            ['nombre' => 'Mateo Chávez', 'club' => 'AZ Alkmaar'],
        ],
    ],
    [
        'icono' => '⚙️',
        'titulo' => 'Mediocampistas',
        'jugadores' => [
            ['nombre' => 'Luis Chávez', 'club' => 'FC Dynamo Moscow'],
            ['nombre' => 'Álvaro Fidalgo', 'club' => 'Club América'],
            ['nombre' => 'Orbelín Pineda', 'club' => 'AEK Athens F.C.'],
            ['nombre' => 'Érik Lira', 'club' => 'Cruz Azul'],
            ['nombre' => 'Luis Romo', 'club' => 'C.D. Guadalajara'],
            ['nombre' => 'Brian Gutiérrez', 'club' => 'C.D. Guadalajara'],
            ['nombre' => 'Obed Vargas', 'club' => 'Atlético de Madrid'],
            ['nombre' => 'Gilberto Mora', 'club' => 'Club Tijuana', 'destacado' => 'Benjamín'],
        ],
    ],
    [
        'icono' => '⚡',
        'titulo' => 'Delanteros',
        'jugadores' => [
            ['nombre' => 'Santiago Giménez', 'club' => 'AC Milan'],
            ['nombre' => 'Raúl Jiménez', 'club' => 'Fulham F.C.'],
            ['nombre' => 'Roberto Alvarado', 'club' => 'C.D. Guadalajara'],
            ['nombre' => 'Alexis Vega', 'club' => 'Deportivo Toluca F.C.'],
            ['nombre' => 'Julián Quiñones', 'club' => 'Al Qadsiah'],
            ['nombre' => 'César Huerta', 'club' => 'R.S.C. Anderlecht'],
            ['nombre' => 'Guillermo Martínez', 'club' => 'Pumas UNAM'],
            ['nombre' => 'Armando González', 'club' => 'C.D. Guadalajara'],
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

$heroImagen = $urlImagenEquipo($equipo['hero_imagen']) ?? $urlImagenEquipo('MexicoI2');
$galeriaFondo = $urlImagenEquipo($equipo['galeria_fondo'] ?? '');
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
            <p class="equipo-ficha__seccion-subtitulo">Cuatro claves del plantel que Aguirre lleva al Mundial 2026.</p>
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
    <section
        class="equipo-ficha__tira<?php echo $galeriaFondo ? ' equipo-ficha__tira--con-fondo' : ''; ?>"
        aria-label="Galería visual de <?php echo s($equipo['nombre']); ?>"
        <?php if ($galeriaFondo) : ?>style="--equipo-tira-fondo: url('<?php echo s($galeriaFondo); ?>')"<?php endif; ?>
    >
        <?php if ($galeriaFondo) : ?>
        <div class="equipo-ficha__tira-overlay" aria-hidden="true"></div>
        <?php endif; ?>
        <div class="equipo-ficha__tira-scroll contenedor-principal equipo-ficha__tira-scroll--<?php echo count($galeria); ?>">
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
