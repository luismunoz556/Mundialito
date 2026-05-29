<?php
$script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$baseUrl = str_replace('\\', '/', dirname($script));
if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}
$baseUrl = rtrim($baseUrl, '/');

$cssFile = __DIR__ . '/../public/build/css/app.css';
$cssVersion = file_exists($cssFile) ? filemtime($cssFile) : time();
$jsFile = __DIR__ . '/../public/build/js/app.js';
$jsVersion = file_exists($jsFile) ? filemtime($jsFile) : time();
$esAdmin = !empty($_SESSION['admin']);
?>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mundialito - Panel</title>
        <link rel="icon" type="image/x-icon" href="<?php echo s($baseUrl); ?>/build/img/Mundialito_New.webp">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo s($baseUrl); ?>/build/css/app.css?v=<?php echo $cssVersion; ?>">
        <script src="<?php echo s($baseUrl); ?>/build/js/app.js?v=<?php echo $jsVersion; ?>" defer></script>
    </head>
    <body>
        <div class="dashboard-layout">
            <aside class="dashboard-sidebar">
                <div class="dashboard-sidebar__top">
                    <h2>Mundialito</h2>
                    <p class="dashboard-sidebar__user">
                        Hola, <?php echo s($_SESSION['nombre'] ?? 'Usuario'); ?>
                    </p>
                </div>
                <div class="dashboard-sidebar__nav-scroll">
                    <nav class="dashboard-sidebar__nav" aria-label="Menú principal">
                        <a href="<?php echo s($baseUrl); ?>/pronosticos#grupos">Grupos</a>
                        <?php if ($esAdmin): ?>
                            <a href="<?php echo s($baseUrl); ?>/pronosticos#gestion-usuarios">Usuarios</a>
                            <a href="<?php echo s($baseUrl); ?>/pronosticos">Configuración</a>
                        <?php endif; ?>
                        <a href="<?php echo s($baseUrl); ?>/registro_pronosticos">Pronósticos</a>
                        <a href="<?php echo s($baseUrl); ?>/tabla_puntos">Tabla puntos</a>
                        <a href="<?php echo s($baseUrl); ?>/logout">Salir</a>
                    </nav>
                </div>
            </aside>
            <main class="dashboard-main">
                <?php echo $contenido; ?>
            </main>
        </div>
    </body>
</html>

