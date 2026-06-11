<?php
$baseUrl = app_base_url();
$assetUrl = app_asset_url();

$cssFile = __DIR__ . '/../public/build/css/app.css';
$cssVersion = file_exists($cssFile) ? filemtime($cssFile) : time();
?>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mundialito - Pronósticos Copa Mundial FIFA 2026</title>
        <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($assetUrl); ?>/build/img/Mundialito_New.webp">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo htmlspecialchars($assetUrl); ?>/build/css/app.css?v=<?php echo $cssVersion; ?>">
        <?php
        $jsFile = __DIR__ . '/../public/build/js/app.js';
        $jsVersion = file_exists($jsFile) ? filemtime($jsFile) : time();
        ?>
        <script src="<?php echo htmlspecialchars($assetUrl); ?>/build/js/app.js?v=<?php echo $jsVersion; ?>" defer></script>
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