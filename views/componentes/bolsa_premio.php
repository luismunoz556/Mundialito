<?php
$bolsaPremio = $bolsaPremio ?? [
    'total' => 0,
    'pagadores' => 0,
    'inscritos' => 0,
    'premio_1' => 0,
    'premio_2' => 0,
    'premio_3' => 0,
];
$total = (float) ($bolsaPremio['total'] ?? 0);
$pagadores = (int) ($bolsaPremio['pagadores'] ?? 0);
$inscritos = (int) ($bolsaPremio['inscritos'] ?? 0);
$premio1 = (float) ($bolsaPremio['premio_1'] ?? 0);
$premio2 = (float) ($bolsaPremio['premio_2'] ?? 0);
$premio3 = (float) ($bolsaPremio['premio_3'] ?? 0);
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
$imgBase = s($assetUrl) . '/build/img';
?>
<section class="bolsa-premio" aria-labelledby="bolsa-premio-titulo">
    <div class="bolsa-premio__brillo" aria-hidden="true"></div>
    <div class="bolsa-premio__contenido">
        <div class="bolsa-premio__visual">
            <div class="bolsa-premio__aro" aria-hidden="true"></div>
            <picture class="bolsa-premio__balon">
                <source srcset="<?php echo $imgBase; ?>/balon_mundial.avif" type="image/avif">
                <img src="<?php echo $imgBase; ?>/balon_mundial.webp" alt="" width="120" height="120" loading="lazy">
            </picture>
            <span class="bolsa-premio__trofeo" aria-hidden="true">🏆</span>
        </div>

        <div class="bolsa-premio__info">
            <p class="bolsa-premio__etiqueta">Copa Mundial FIFA 2026</p>
            <h3 id="bolsa-premio-titulo" class="bolsa-premio__titulo">Bolsa del premio</h3>
            <p class="bolsa-premio__subtitulo">Monto acumulado por las inscripciones de todos los participantes</p>

            <div class="bolsa-premio__monto-wrap">
                <span class="bolsa-premio__simbolo" aria-hidden="true">$</span>
                <span
                    class="bolsa-premio__monto"
                    data-bolsa-contador
                    data-bolsa-total="<?php echo s(number_format($total, 2, '.', '')); ?>"
                >0</span>
                <span class="bolsa-premio__moneda">COL</span>
            </div>

            <div class="bolsa-premio__stats">
                <span class="bolsa-premio__stat">
                    <strong><?php echo $pagadores; ?></strong>
                    <?php echo $pagadores === 1 ? 'pagó inscripción' : 'pagaron inscripción'; ?>
                </span>
                <span class="bolsa-premio__stat-sep" aria-hidden="true">·</span>
                <span class="bolsa-premio__stat">
                    <strong><?php echo $inscritos; ?></strong>
                    <?php echo $inscritos === 1 ? 'participante' : 'participantes'; ?>
                </span>
            </div>
        </div>
    </div>

    <div class="bolsa-premio__podio" role="list" aria-label="Distribución del premio">
        <article class="bolsa-premio__puesto bolsa-premio__puesto--oro" role="listitem">
            <span class="bolsa-premio__medalla" aria-hidden="true">🥇</span>
            <span class="bolsa-premio__puesto-label">1.er lugar</span>
            <span class="bolsa-premio__puesto-porcentaje">70%</span>
            <span class="bolsa-premio__puesto-monto" data-bolsa-contador data-bolsa-total="<?php echo s(number_format($premio1, 2, '.', '')); ?>">$0</span>
        </article>
        <article class="bolsa-premio__puesto bolsa-premio__puesto--plata" role="listitem">
            <span class="bolsa-premio__medalla" aria-hidden="true">🥈</span>
            <span class="bolsa-premio__puesto-label">2.º lugar</span>
            <span class="bolsa-premio__puesto-porcentaje">20%</span>
            <span class="bolsa-premio__puesto-monto" data-bolsa-contador data-bolsa-total="<?php echo s(number_format($premio2, 2, '.', '')); ?>">$0</span>
        </article>
        <article class="bolsa-premio__puesto bolsa-premio__puesto--bronce" role="listitem">
            <span class="bolsa-premio__medalla" aria-hidden="true">🥉</span>
            <span class="bolsa-premio__puesto-label">3.er lugar</span>
            <span class="bolsa-premio__puesto-porcentaje">10%</span>
            <span class="bolsa-premio__puesto-monto" data-bolsa-contador data-bolsa-total="<?php echo s(number_format($premio3, 2, '.', '')); ?>">$0</span>
        </article>
    </div>
</section>
