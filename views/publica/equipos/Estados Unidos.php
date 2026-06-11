<?php
$baseUrl = $baseUrl ?? app_base_url();
$assetUrl = $assetUrl ?? app_asset_url();
$equipoSlug = $equipoSlug ?? 'Estados Unidos';

$equipo = [
    'nombre' => 'Estados Unidos',
    'slug' => $equipoSlug,
    'escudo' => 'usa-national-team-footballlogos-org',
    'colores' => ['#BF0A30', '#FFFFFF', '#002868'],
    'etiquetas' => ['Anfitrión 2026', 'USMNT', '26 convocados'],
    'intro' => '¡La historia se escribe en casa! Con el orgullo de jugar ante nuestra gente, la energía de una nación entera empujando desde las tribunas y el sueño de conquistar el planeta fútbol, presentamos la lista oficial de los 26 jugadores elegidos por Mauricio Pochettino para defender las barras y las estrellas en la gran cita mundialista de 2026. Este grupo combina la madurez de una generación que ya sabe lo que es jugar una Copa del Mundo con la audacia de jóvenes talentos listos para consolidar el fútbol norteamericano en la élite global.',
    'cierre' => 'No es solo un torneo; es el momento que todo el país ha estado esperando. 26 guerreros en la cancha, millones de voces en las gradas y una sola bandera en el pecho. Con el liderazgo de nuestro capitán Christian Pulisic, la experiencia acumulada de un grupo unido y la disciplina táctica de nuestro cuerpo técnico, salimos a jugar el torneo de nuestras vidas. La localía no es una presión, es nuestro motor. ¡Hagamos historia en nuestra propia casa! ¡GO USMNT! ¡LETS GO USA!',
    'hero_imagen' => 'EEUU1',
    'galeria' => ['EEUU2', 'EEUU3'],
    'galeria_fondo' => 'EEUU4',
];

$pilares = [
    [
        'icono' => '🏠',
        'titulo' => 'Localía histórica',
        'texto' => 'Jugar el Mundial en casa convierte cada partido en una oportunidad única para escribir una nueva página del fútbol estadounidense.',
    ],
    [
        'icono' => '🧭',
        'titulo' => 'Generación madura',
        'texto' => 'Jugadores con experiencia mundialista se combinan con jóvenes listos para dar el salto definitivo a la élite.',
    ],
    [
        'icono' => '⭐',
        'titulo' => 'Liderazgo Pulisic',
        'texto' => 'El capitán encabeza un ataque con referencia internacional y la responsabilidad de marcar el rumbo del equipo.',
    ],
    [
        'icono' => '🎯',
        'titulo' => 'Visión Pochettino',
        'texto' => 'Disciplina táctica, intensidad y unión de grupo bajo un entrenador que exige el máximo en cada fase del torneo.',
    ],
];

$referentes = [
    ['iniciales' => 'CP', 'nombre' => 'Christian Pulisic', 'rol' => 'Capitán y referente'],
    ['iniciales' => 'WM', 'nombre' => 'Weston McKennie', 'rol' => 'Motor del mediocampo'],
    ['iniciales' => 'MP', 'nombre' => 'Mauricio Pochettino', 'rol' => 'Entrenador'],
];

$plantel = [
    [
        'icono' => '🧤',
        'titulo' => 'Guardametas',
        'jugadores' => [
            ['nombre' => 'Matt Turner', 'club' => 'New York City FC'],
            ['nombre' => 'Matt Freese', 'club' => 'New England Revolution'],
            ['nombre' => 'Chris Brady', 'club' => 'Chicago Fire FC'],
        ],
    ],
    [
        'icono' => '🛡️',
        'titulo' => 'Defensores',
        'jugadores' => [
            ['nombre' => 'Chris Richards', 'club' => 'Crystal Palace'],
            ['nombre' => 'Antonee Robinson', 'club' => 'Fulham FC'],
            ['nombre' => 'Sergiño Dest', 'club' => 'PSV Eindhoven'],
            ['nombre' => 'Tim Ream', 'club' => 'Charlotte FC'],
            ['nombre' => 'Joe Scally', 'club' => 'Borussia Mönchengladbach'],
            ['nombre' => 'Miles Robinson', 'club' => 'FC Cincinnati'],
            ['nombre' => 'Mark McKenzie', 'club' => 'Toulouse FC'],
            ['nombre' => 'Auston Trusty', 'club' => 'Celtic FC'],
            ['nombre' => 'Max Arfsten', 'club' => 'Columbus Crew'],
            ['nombre' => 'Alex Freeman', 'club' => 'Villarreal CF'],
        ],
    ],
    [
        'icono' => '⚙️',
        'titulo' => 'Mediocampistas',
        'jugadores' => [
            ['nombre' => 'Weston McKennie', 'club' => 'Juventus'],
            ['nombre' => 'Tyler Adams', 'club' => 'AFC Bournemouth'],
            ['nombre' => 'Gio Reyna', 'club' => 'Borussia Mönchengladbach'],
            ['nombre' => 'Malik Tillman', 'club' => 'Bayer Leverkusen'],
            ['nombre' => 'Sebastian Berhalter', 'club' => 'Vancouver Whitecaps FC'],
            ['nombre' => 'Cristian Roldan', 'club' => 'Seattle Sounders FC'],
        ],
    ],
    [
        'icono' => '⚡',
        'titulo' => 'Delanteros',
        'jugadores' => [
            ['nombre' => 'Christian Pulisic', 'club' => 'AC Milan', 'destacado' => 'Capitán'],
            ['nombre' => 'Folarin Balogun', 'club' => 'AS Monaco'],
            ['nombre' => 'Timothy Weah', 'club' => 'Olympique de Marsella'],
            ['nombre' => 'Brenden Aaronson', 'club' => 'Leeds United'],
            ['nombre' => 'Ricardo Pepi', 'club' => 'PSV Eindhoven'],
            ['nombre' => 'Haji Wright', 'club' => 'Coventry City'],
            ['nombre' => 'Alejandro Zendejas', 'club' => 'Club América'],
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

$heroImagen = $urlImagenEquipo($equipo['hero_imagen']) ?? $urlImagenEquipo('EEUU2');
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
            <p class="equipo-ficha__seccion-subtitulo">Cuatro claves del plantel que Pochettino lleva al Mundial 2026.</p>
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
