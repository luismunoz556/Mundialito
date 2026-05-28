<?php
$script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$baseUrl = str_replace('\\', '/', dirname($script));
if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}
$baseUrl = rtrim($baseUrl, '/');

$cssFile = __DIR__ . '/../public/build/css/app.css';
$cssVersion = file_exists($cssFile) ? filemtime($cssFile) : time();
?>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mundialito - Pronósticos Copa Mundial FIFA 2026</title>
        <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($baseUrl); ?>/build/img/Mundialito_New.webp">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo htmlspecialchars($baseUrl); ?>/build/css/app.css?v=<?php echo $cssVersion; ?>">
    </head>
    <body>
        <?php echo $contenido; ?>
        <script>
            (function () {
                const alerts = document.querySelectorAll('.alerta');
                if (!alerts || alerts.length === 0) return;
                setTimeout(function () {
                    alerts.forEach(function (alerta) {
                        alerta.style.display = 'none';
                    });
                }, 5000);
            })();
        </script>
    </body>
</html>