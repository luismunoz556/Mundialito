<?php
$baseUrl = $baseUrl ?? '';
$assetUrl = $assetUrl ?? app_asset_url();
$claseExtra = $claseExtra ?? '';
$poster = $poster ?? ($assetUrl . '/build/img/mun01.webp');
$videoSrc = $assetUrl . '/build/img/videoFifa.mp4';
$clase = trim('mundial-video ' . $claseExtra);
?>
<div class="<?php echo s($clase); ?>" data-mundial-video>
    <video
        class="mundial-video__player"
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        poster="<?php echo s($poster); ?>"
        aria-hidden="true"
    >
        <source src="<?php echo s($videoSrc); ?>" type="video/mp4">
    </video>
    <div class="mundial-video__overlay" aria-hidden="true"></div>
</div>
