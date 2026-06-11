<?php
$baseUrl = $baseUrl ?? app_base_url();
$assetUrl = $assetUrl ?? app_asset_url();
$equipoSlug = $equipoSlug ?? 'Brasil';

$equipo = [
    'nombre' => 'Brasil',
    'slug' => $equipoSlug,
    'escudo' => 'brazil-national-team-footballlogos-org',
    'colores' => ['#009739', '#FEDD00', '#002776'],
    'etiquetas' => ['Rumbo al Hexa', 'Mundial 2026', 'Seleção Brasileira'],
    'intro' => '¡En busca de la sexta estrella! Con la alegría que nos define, la magia en los pies y el peso de la camiseta más laureada del planeta, presentamos la lista oficial de los elegidos para defender el verdeamarelo en la gran cita mundialista de 2026. Bajo la dirección estratégica de Carlo Ancelotti, este grupo combina la experiencia de líderes históricos con el desparpajo y la velocidad de una nueva generación lista para conquistar el mundo.',
    'cierre' => 'Representar a la Seleção no es vestir una camiseta; es llevar el alma, el ritmo y la esperanza de más de 200 millones de brasileños. Volvemos al escenario mundial con el respeto a nuestra historia y el hambre de gloria intacta. Con la magia de nuestros delanteros, el equilibrio de nuestros guerreros y la guía de un cuerpo técnico ganador, salimos a jugar cada partido como una final. ¡El Joga Bonito está listo para escribir un nuevo capítulo! ¡RUMO AO HEXA, BRASIL!',
    'hero_imagen' => 'Brasil1',
    'galeria' => ['Brasil2', 'Brasil3'],
    'galeria_fondo' => 'Brasil4',
];

$pilares = [
    [
        'icono' => '⭐',
        'titulo' => 'Rumbo al Hexa',
        'texto' => 'La Seleção vuelve al Mundial con la meta clara de sumar una sexta estrella a su legendaria historia.',
    ],
    [
        'icono' => '🎨',
        'titulo' => 'Joga Bonito',
        'texto' => 'Creatividad, ritmo y desparpajo ofensivo siguen siendo el ADN de un fútbol que enamora al mundo.',
    ],
    [
        'icono' => '🛡️',
        'titulo' => 'Liderazgo sólido',
        'texto' => 'Marquinhos y referentes con experiencia europea sostienen la estructura del grupo en cada línea.',
    ],
    [
        'icono' => '🏆',
        'titulo' => 'Visión Ancelotti',
        'texto' => 'Un entrenador ganador une generaciones, equilibra estrellas y proyecta un Brasil competitivo en 2026.',
    ],
];

$referentes = [
    ['iniciales' => 'MA', 'nombre' => 'Marquinhos', 'rol' => 'Capitán y referente'],
    ['iniciales' => 'VJ', 'nombre' => 'Vinícius Júnior', 'rol' => 'Estrella ofensiva'],
    ['iniciales' => 'CA', 'nombre' => 'Carlo Ancelotti', 'rol' => 'Entrenador'],
];

$plantel = [
    [
        'icono' => '🧤',
        'titulo' => 'Porteros',
        'jugadores' => [
            ['nombre' => 'Alisson Becker', 'club' => 'Liverpool'],
            ['nombre' => 'Ederson', 'club' => 'Fenerbahçe'],
            ['nombre' => 'Weverton', 'club' => 'Grêmio'],
        ],
    ],
    [
        'icono' => '🛡️',
        'titulo' => 'Defensores',
        'jugadores' => [
            ['nombre' => 'Marquinhos', 'club' => 'Paris Saint-Germain', 'destacado' => 'Capitán'],
            ['nombre' => 'Gabriel Magalhães', 'club' => 'Arsenal'],
            ['nombre' => 'Bremer', 'club' => 'Juventus'],
            ['nombre' => 'Léo Pereira', 'club' => 'Flamengo'],
            ['nombre' => 'Roger Ibáñez', 'club' => 'Al Ahli'],
            ['nombre' => 'Danilo', 'club' => 'Flamengo'],
            ['nombre' => 'Alex Sandro', 'club' => 'Flamengo'],
            ['nombre' => 'Douglas Santos', 'club' => 'Zenit'],
            ['nombre' => 'Wesley', 'club' => 'AS Roma'],
        ],
    ],
    [
        'icono' => '⚙️',
        'titulo' => 'Mediocampistas',
        'jugadores' => [
            ['nombre' => 'Casemiro', 'club' => 'Manchester United'],
            ['nombre' => 'Bruno Guimarães', 'club' => 'Newcastle United'],
            ['nombre' => 'Lucas Paquetá', 'club' => 'Flamengo'],
            ['nombre' => 'Fabinho', 'club' => 'Al Ittihad'],
            ['nombre' => 'Danilo Santos', 'club' => 'Botafogo'],
        ],
    ],
    [
        'icono' => '⚡',
        'titulo' => 'Delanteros',
        'jugadores' => [
            ['nombre' => 'Vinícius Júnior', 'club' => 'Real Madrid'],
            ['nombre' => 'Neymar Jr.', 'club' => 'Santos'],
            ['nombre' => 'Raphinha', 'club' => 'FC Barcelona'],
            ['nombre' => 'Rodrygo', 'club' => 'Real Madrid'],
            ['nombre' => 'Endrick', 'club' => 'Olympique Lyonnais'],
            ['nombre' => 'Gabriel Martinelli', 'club' => 'Arsenal'],
            ['nombre' => 'Matheus Cunha', 'club' => 'Manchester United'],
            ['nombre' => 'Luiz Henrique', 'club' => 'Zenit'],
            ['nombre' => 'Igor Thiago', 'club' => 'Brentford'],
            ['nombre' => 'Rayan', 'club' => 'AFC Bournemouth'],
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

$heroImagen = $urlImagenEquipo($equipo['hero_imagen']) ?? $urlImagenEquipo('Brasil2');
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
            <p class="equipo-ficha__seccion-subtitulo">Cuatro claves del plantel que Ancelotti lleva al Mundial 2026.</p>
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
