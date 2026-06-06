<?php
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
?>
<div class="auth-pagina">
    <header class="auth-header">
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="auth-header__logo" aria-label="Mundialito inicio">
            <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/Mundialito_New.webp" alt="Mundialito" class="auth-header__logo-img">
            <span class="auth-header__logo-texto">Mundialito</span>
        </a>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/login" class="auth-header__enlace">Iniciar sesión</a>
    </header>

    <main class="auth-main contenedor-principal">
        <div class="auth-tarjeta">
            <?php $alertas = $alertas ?? []; ?>
            <?php foreach ($alertas as $tipo => $mensajes) : ?>
                <?php foreach ($mensajes as $mensaje) : ?>
                    <div class="alerta <?php echo s($tipo); ?>">
                        <?php echo s($mensaje); ?>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <h1 class="auth-tarjeta__titulo">Nueva contraseña</h1>
            <p class="auth-tarjeta__subtitulo">Introduce tu email y tu nueva contraseña.</p>

            <form action="<?php echo s($baseUrl); ?>/olvidar_password" method="post" class="auth-formulario">
                <div class="auth-formulario__logo">
                    <img src="<?php echo s($assetUrl); ?>/build/img/Mundialito_New.webp" alt="Mundialito" class="auth-formulario__logo-img">
                </div>
                <div class="auth-formulario__campo">
                    <label for="olvidar-email" class="auth-formulario__label">Email</label>
                    <input type="email" id="olvidar-email" name="email" class="auth-formulario__input" required
                           placeholder="correo@ejemplo.com" autocomplete="email">
                </div>
                <div class="auth-formulario__campo">
                    <label for="olvidar-password" class="auth-formulario__label">Nueva contraseña</label>
                    <input type="password" id="olvidar-password" name="nueva_password" class="auth-formulario__input" required
                           minlength="6" placeholder="Tu nueva contraseña" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn--principal auth-formulario__btn">Actualizar</button>
            </form>
            <div class="enlaces">
                <a href="<?php echo s($baseUrl); ?>/login" class="enlace">Volver al inicio de sesión</a>
            </div>
        </div>
    </main>
</div>
