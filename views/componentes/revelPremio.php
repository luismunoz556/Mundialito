<?php
$usuario = $usuario ?? null;
$ganador = $ganador ?? null;
$puntosGanador = (int) ($ganador['points'] ?? 0);
$nombreGanador = $usuario ? trim((string) ($usuario->nombre ?? '')) : '';
$tieneGanador = $usuario && $nombreGanador !== '';
?>
<section
    class="revel-premio"
    data-revel-premio
    aria-labelledby="revel-premio-titulo"
    <?php if ($tieneGanador) : ?>data-revel-activo="1"<?php endif; ?>
>
    <div class="revel-premio__atmosfera" aria-hidden="true">
        <div class="revel-premio__trionda">
            <div
                class="tenor-gif-embed revel-premio__trionda-embed"
                data-postid="2455092587188515321"
                data-share-method="host"
                data-aspect-ratio="1.22059"
                data-width="100%"
            >
                <a href="https://tenor.com/view/trionda-gif-2455092587188515321">Trionda GIF</a>
                from
                <a href="https://tenor.com/search/trionda-gifs">Trionda GIFs</a>
            </div>
        </div>
        <canvas class="revel-premio__confeti" data-revel-confeti></canvas>
        <div class="revel-premio__serpentinas">
            <?php for ($i = 1; $i <= 12; $i++) : ?>
                <span class="revel-premio__serpentina revel-premio__serpentina--<?php echo $i; ?>"></span>
            <?php endfor; ?>
        </div>
        <div class="revel-premio__destellos">
            <span></span><span></span><span></span><span></span>
        </div>
    </div>
    <script type="text/javascript" async src="https://tenor.com/embed.js"></script>

    <div class="revel-premio__orquesta" aria-hidden="true">
        <div class="revel-premio__bombo revel-premio__bombo--izq">
            <svg viewBox="0 0 120 120" role="img" focusable="false">
                <defs>
                    <radialGradient id="bomboPiel" cx="40%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#fff8e7"/>
                        <stop offset="55%" stop-color="#e8c48a"/>
                        <stop offset="100%" stop-color="#b8894a"/>
                    </radialGradient>
                </defs>
                <ellipse cx="60" cy="62" rx="46" ry="46" fill="url(#bomboPiel)" stroke="#6b3f1a" stroke-width="5"/>
                <ellipse cx="60" cy="62" rx="34" ry="34" fill="none" stroke="#8b5a2b" stroke-width="2" opacity="0.55"/>
                <circle cx="60" cy="62" r="6" fill="#5c3310"/>
                <path d="M22 40 Q60 18 98 40" fill="none" stroke="#d4a017" stroke-width="3" stroke-linecap="round"/>
                <path d="M20 82 Q60 104 100 82" fill="none" stroke="#d4a017" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="revel-premio__baqueta revel-premio__baqueta--a"></span>
            <span class="revel-premio__baqueta revel-premio__baqueta--b"></span>
        </div>

        <div class="revel-premio__platillos">
            <span class="revel-premio__platillo revel-premio__platillo--izq"></span>
            <span class="revel-premio__platillo revel-premio__platillo--der"></span>
            <span class="revel-premio__crash"></span>
        </div>

        <div class="revel-premio__bombo revel-premio__bombo--der">
            <svg viewBox="0 0 120 120" role="img" focusable="false">
                <defs>
                    <radialGradient id="bomboPiel2" cx="40%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#fff8e7"/>
                        <stop offset="55%" stop-color="#e8c48a"/>
                        <stop offset="100%" stop-color="#b8894a"/>
                    </radialGradient>
                </defs>
                <ellipse cx="60" cy="62" rx="46" ry="46" fill="url(#bomboPiel2)" stroke="#6b3f1a" stroke-width="5"/>
                <ellipse cx="60" cy="62" rx="34" ry="34" fill="none" stroke="#8b5a2b" stroke-width="2" opacity="0.55"/>
                <circle cx="60" cy="62" r="6" fill="#5c3310"/>
                <path d="M22 40 Q60 18 98 40" fill="none" stroke="#d4a017" stroke-width="3" stroke-linecap="round"/>
                <path d="M20 82 Q60 104 100 82" fill="none" stroke="#d4a017" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="revel-premio__baqueta revel-premio__baqueta--a"></span>
            <span class="revel-premio__baqueta revel-premio__baqueta--b"></span>
        </div>
    </div>

    <div class="revel-premio__contenido">
        <p class="revel-premio__etiqueta">¡Juego Finalizado!</p>
        <h3 id="revel-premio-titulo" class="revel-premio__titulo">Campeón del Mundialito</h3>

        <?php if ($tieneGanador) : ?>
            <div class="revel-premio__corona" aria-hidden="true">👑</div>
            <p class="revel-premio__nombre"><?php echo s($nombreGanador); ?></p>
            <div class="revel-premio__puntos-wrap">
                <span class="revel-premio__puntos-label">Puntos totales</span>
                <span class="revel-premio__puntos"><?php echo number_format($puntosGanador, 0, ',', '.'); ?></span>
            </div>
            <p class="revel-premio__mensaje">
                La final ya tiene dueña. Celebramos con toda la emoción y el orgullo la gran ganadora de esta edición.
            </p>
            
            <p class="revel-premio__mensaje">
                Gracias a todos los participantes por el estudiamiento jornada a jornada y el esfuerzo que han puesto para llegar a este momento.
            </p>
        <?php else : ?>
            <p class="revel-premio__mensaje revel-premio__mensaje--vacio">
                Aún no hay un ganador confirmado. Cuando termine la final, el campeón aparecerá aquí.
            </p>
        <?php endif; ?>
    </div>
</section>
