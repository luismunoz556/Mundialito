<?php
$participantes = $participantes ?? [];
?>
<section class="lista-participantes lista-participantes--fantasy contenedor-principal">
    <h1 class="lista-participantes__titulo">Tabla general de puntos</h1>
    <p class="lista-participantes__subtitulo">Ranking del torneo con podio, efectividad y última fecha acertada.</p>
    <?php include __DIR__ . '/../componentes/tabla_ranking.php'; ?>
</section>
