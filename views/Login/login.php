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
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/registro" class="auth-header__enlace">Crear cuenta</a>
    </header>

    <main class="auth-main contenedor-principal">
        <div class="auth-tarjeta">
            <?php $alertas = $alertas ?? []; ?>
            <?php foreach($alertas as $tipo => $mensajes) : ?>
                <?php foreach($mensajes as $mensaje) : ?>
                    <div class="alerta <?php echo s($tipo); ?>">
                        <?php echo s($mensaje); ?>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <?php if (isset($_GET['reset']) && (string) $_GET['reset'] === '1') : ?>
                <div class="alerta success">
                    <p>Contraseña actualizada correctamente. Ya puedes iniciar sesión.</p>
                </div>
            <?php endif; ?>
            <h1 class="auth-tarjeta__titulo">Iniciar sesión</h1>
            <p class="auth-tarjeta__subtitulo">Accede con tu email y contraseña.</p>

            <form action="<?php echo s($baseUrl); ?>/login" method="post" class="auth-formulario">
                <div class="auth-formulario__logo">
                    <img src="<?php echo s($assetUrl); ?>/build/img/Mundialito_New.webp" alt="Mundialito" class="auth-formulario__logo-img">
                </div>
                <div class="auth-formulario__campo">
                    <label for="login-email" class="auth-formulario__label">Email</label>
                    <input type="email" id="login-email" name="email" class="auth-formulario__input" required
                           placeholder="correo@ejemplo.com" autocomplete="email">
                </div>
                <div class="auth-formulario__campo">
                    <label for="login-password" class="auth-formulario__label">Contraseña</label>
                    <div class="auth-formulario__password">
                        <input type="password" id="login-password" name="password" class="auth-formulario__input" required
                               placeholder="Tu contraseña" autocomplete="current-password">
                        <button
                            type="button"
                            class="auth-formulario__toggle-password"
                            data-toggle-password
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                            aria-controls="login-password"
                        >
                            <span class="auth-formulario__toggle-password-ico" aria-hidden="true">👁</span>
                            <span class="auth-formulario__toggle-password-texto" data-toggle-texto>Ver</span>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn--principal auth-formulario__btn">Entrar</button>
            </form>
            <div class = "enlaces">
                <a href="<?php echo s($baseUrl); ?>/registro" class="enlace">¿No tienes cuenta? Regístrate</a>
                <a href="<?php echo s($baseUrl); ?>/olvidar_password" class="enlace">¿Se te olvidó tu contraseña?</a>
                
            </div>
        </div>
    </main>
</div>
