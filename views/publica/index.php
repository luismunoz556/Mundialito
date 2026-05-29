<?php
$baseUrl = $baseUrl ?? '';
$grupos = $grupos ?? [];
$escudos = catalogo_escudos_mundial();
?>
<main class="portada-mundialito">
    <header class="portada-header">
        <div class="portada-header__contenedor contenedor-principal">
            <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/" class="portada-header__logo" aria-label="Mundialito inicio">
                <img src="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/Mundialito_New.webp" alt="" class="portada-header__logo-img">
                <span class="portada-header__logo-texto">Mundialito</span>
            </a>
            <div class = "contenedor_enlaces">   
                <a href="#grupos" class="portada-header__btn btn_enlaces">Grupos</a>
                <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/lista" class="portada-header__btn btn_enlaces">Lista Participantes</a>
                <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/login" class="portada-header__btn btn_enlaces">Iniciar sesión</a>
            </div>
        </div>
    </header>

    <section class="portada-hero">
        <div class="portada-hero__fondo" role="presentation" aria-hidden="true"></div>
        <div class="portada-hero__overlay"></div>
      
        <div class="portada-hero__contenido contenedor-principal">
            <p class="portada-hero__etiqueta">Torneo de pronósticos</p>
            <h1 class="portada-hero__titulo">Copa Mundial FIFA 2026</h1>
            <p class="portada-hero__subtitulo">Regístrate, pronostica los marcadores y compite por la mejor puntuación.</p>
            <a href="#reglas" class="portada-hero__enlace-reglas">Ver reglas del torneo</a>
        </div>
    </section>

    <section class="portada-reglas contenedor-principal" id="reglas">
        <h2 class="portada-reglas__titulo">Reglas del torneo</h2>
        <div class="portada-reglas__contenido">
            <div class="portada-reglas__bloque">
                <h3 class="portada-reglas__subtitulo">Planillas y plazos</h3>
                <p class="portada-reglas__texto">Cada semana se habilitan las planillas para que puedas colocar tus pronósticos de marcador. Podrás editar tus pronósticos hasta <strong>una hora antes</strong> de que inicie cada partido; después de ese momento ya no será posible modificarlos.</p>
                <p class="portada-reglas__texto">Solo los usuarios que hayan generado el <strong>pago de la inscripción</strong> podrán registrar sus marcadores y participar en la tabla de posiciones.</p>
                <p class="portada-reglas__texto">El premio se sortea segun el monto acumulado de los pagos de la inscripción. <strong>El primer lugar ganara el 70% del monto acumulado</strong>. El segundo lugar ganara el 20% y el tercer lugar ganara el 10%.</p>
            </div>
            <div class="portada-reglas__bloque portada-reglas__bloque--puntos">
                <h3 class="portada-reglas__subtitulo">Puntuación</h3>
                <ul class="portada-reglas__lista">
                    <li><span class="portada-reglas__puntos">5 puntos</span> por acertar el resultado del partido (ganador o empate).</li>
                    <li><span class="portada-reglas__puntos">10 puntos</span> por acertar el marcador exacto.</li>
                </ul>
            </div>
            <div class="portada-reglas__bloque portada-reglas__bloque--destacado">
                <p class="portada-reglas__texto">Solo los usuarios que hayan generado el <strong>pago de la inscripción</strong> podrán registrar sus marcadores y participar en la tabla de posiciones.</p>
            </div>
        </div>
    </section>

    <?php
    $modoNav = 'tabs';
    $claseExtra = 'contenedor-principal';
    include __DIR__ . '/../componentes/seccion_grupos.php';
    ?>

    <section class="portada-escudos" aria-labelledby="portada-escudos-titulo">
        <h2 id="portada-escudos-titulo" class="portada-escudos__titulo">Selecciones del Mundial 2026</h2>
        <div class="portada-escudos__marquee" aria-hidden="true">
            <div class="portada-escudos__marquee-inner">
                <?php foreach (array_merge($escudos, $escudos) as $e) : ?>
                <div class="portada-escudos__marquee-item">
                    <img src="<?php echo htmlspecialchars($baseUrl); ?>/build/img/<?php echo htmlspecialchars($e['file']); ?>.webp" alt="" width="56" height="56" loading="lazy" class="portada-escudos__img">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="portada-escudos__grid contenedor-principal">
            <?php foreach ($escudos as $e) : ?>
            <div class="portada-escudos__item" title="<?php echo htmlspecialchars($e['nombre']); ?>">
                <img src="<?php echo htmlspecialchars($baseUrl); ?>/build/img/<?php echo htmlspecialchars($e['file']); ?>.webp" alt="<?php echo htmlspecialchars($e['nombre']); ?>" width="64" height="64" loading="lazy" class="portada-escudos__img">
                <span class="portada-escudos__nombre"><?php echo htmlspecialchars($e['nombre']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="portada-galeria contenedor-principal" aria-hidden="true">
        <div class="portada-galeria__grid">
            <picture class="portada-galeria__item">
                <source srcset="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/mun02.avif" type="image/avif">
                <img src="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/mun02.webp" alt="" loading="lazy">
            </picture>
            <picture class="portada-galeria__item">
                <source srcset="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/mun03.avif" type="image/avif">
                <img src="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/mun03.webp" alt="" loading="lazy">
            </picture>
            <picture class="portada-galeria__item">
                <source srcset="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/mun04.avif" type="image/avif">
                <img src="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/build/img/mun04.webp" alt="" loading="lazy">
            </picture>
        </div>
    </section>

    <section class="portada-info contenedor-principal">
        <h2 class="portada-info__titulo">¿De qué se trata?</h2>
        <div class="portada-info__bloque">
            <p class="portada-info__texto">
                <strong>Mundialito</strong> es un torneo de pronósticos para la Copa Mundial de la FIFA 2026.
                Los usuarios pueden registrarse de forma gratuita y, antes de cada partido,
                indicar el marcador que creen que terminará el encuentro.
            </p>
            <p class="portada-info__texto">
                Según lo que aciertes (resultado exacto, ganador o empate), se te irán sumando puntos.
                Al final del mundial, quien más puntos tenga lidera la tabla y se lleva la gloria.
            </p>
        </div>

        <ul class="portada-pasos">
            <li class="portada-pasos__item">
                <span class="portada-pasos__numero" aria-hidden="true">1</span>
                <span class="portada-pasos__texto">Regístrate y crea tu cuenta</span>
            </li>
            <li class="portada-pasos__item">
                <span class="portada-pasos__numero" aria-hidden="true">2</span>
                <span class="portada-pasos__texto">Pronostica el marcador de cada partido</span>
            </li>
            <li class="portada-pasos__item">
                <span class="portada-pasos__numero" aria-hidden="true">3</span>
                <span class="portada-pasos__texto">Suma puntos por tus aciertos y sube en la tabla</span>
            </li>
        </ul>

        <div class="portada-cta">
            <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/login" class="btn btn--principal">Iniciar sesión</a>
            <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/registro" class="btn btn--secundario">Crear cuenta</a>
        </div>
    </section>

    <footer class="portada-footer">
        <div class="contenedor-principal">
            <p class="portada-footer__texto">Mundialito — Luis Muñoz Dev - 2026</p>
        </div>
    </footer>
</main>
