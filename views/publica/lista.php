<?php
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
$participantes = $participantes ?? [];
?>
<main class="portada-mundialito">
    <header class="portada-header">
        <div class="portada-header__contenedor contenedor-principal">
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="portada-header__logo" aria-label="Mundialito inicio">
                <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/Mundialito_New.webp" alt="" class="portada-header__logo-img">
                <span class="portada-header__logo-texto">Mundialito</span>
            </a>
            <div class="contenedor_enlaces">
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/lista" class="portada-header__btn btn_enlaces">Lista Participantes</a>
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/login" class="portada-header__btn btn_enlaces">Iniciar sesión</a>
            </div>
        </div>
    </header>

    <section class="lista-participantes lista-participantes--fantasy contenedor-principal">
        <h1 class="lista-participantes__titulo">Tabla de posiciones</h1>
        <p class="lista-participantes__subtitulo">Ranking en vivo con aciertos, efectividad y movimiento por jornada.</p>
        <?php include __DIR__ . '/../componentes/tabla_ranking.php'; ?>
    </section>

    <footer class="portada-footer">
        <div class="contenedor-principal">
            <p class="portada-footer__texto">Mundialito — Luis Muñoz Dev - 2026</p>
        </div>
    </footer>
</main>
