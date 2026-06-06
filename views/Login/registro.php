<?php
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
?>
<div class="auth-pagina auth-pagina--registro">
    <header class="auth-header">
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="auth-header__logo" aria-label="Mundialito inicio">
            <img src="<?php echo htmlspecialchars($assetUrl); ?>/build/img/Mundialito_New.webp" alt="Mundialito" class="auth-header__logo-img">
            <span class="auth-header__logo-texto">Mundialito</span>
        </a>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/login" class="auth-header__enlace">¿Ya tienes cuenta? Iniciar sesión</a>
    </header>

    <main class="auth-main auth-main--registro contenedor-principal">
        <div class="auth-registro-layout">
            <div class="auth-registro-layout__video" aria-hidden="true">
                <?php
                $claseExtra = 'auth-registro-layout__player';
                include __DIR__ . '/../componentes/video_fifa.php';
                ?>
                <div class="auth-registro-layout__video-texto">
                    <p class="auth-registro-layout__etiqueta">Copa Mundial FIFA 2026</p>
                    <p class="auth-registro-layout__frase">Únete al torneo de pronósticos Mundialito</p>
                </div>
            </div>

            <div class="auth-tarjeta">
                <?php $alertas = $alertas ?? []; ?>
                <?php foreach ($alertas as $tipo => $mensajes) : ?>
                    <?php foreach ($mensajes as $mensaje) : ?>
                        <div class="alerta <?php echo s($tipo); ?>">
                            <?php echo s($mensaje); ?>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php if (isset($_GET['exito'])) : ?>
                    <div class="alerta success">
                        <p>Usuario creado correctamente. Espera la aprobación del administrador para ingresar.</p>
                    </div>
                <?php endif; ?>
                <h1 class="auth-tarjeta__titulo">Crear cuenta</h1>
                <p class="auth-tarjeta__subtitulo">Regístrate para participar en el torneo de pronósticos.</p>

                <form action="<?php echo s($baseUrl); ?>/registro" method="post" class="auth-formulario">
                    <div class="auth-formulario__campo">
                        <label for="registro-nombre" class="auth-formulario__label">Nombre</label>
                        <input type="text" id="registro-nombre" name="nombre" class="auth-formulario__input"
                               placeholder="Tu nombre" autocomplete="name">
                    </div>
                    <div class="auth-formulario__campo">
                        <label for="registro-email" class="auth-formulario__label">Email</label>
                        <input type="email" id="registro-email" name="email" class="auth-formulario__input"
                               placeholder="correo@ejemplo.com" autocomplete="email">
                    </div>
                    <div class="auth-formulario__campo">
                        <label for="registro-password" class="auth-formulario__label">Contraseña</label>
                        <input type="password" id="registro-password" name="password" class="auth-formulario__input"
                               placeholder="Mínimo 6 caracteres" autocomplete="new-password" minlength="6">
                    </div>
                    <button type="submit" class="btn btn--principal auth-formulario__btn">Registrarme</button>
                </form>
            </div>
        </div>
    </main>
</div>
