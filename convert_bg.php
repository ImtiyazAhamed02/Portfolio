<?php
$basePath = __DIR__ . '/assets/images/backgrounds';
$imgs = ['3d_bg_about','3d_bg_services','3d_bg_contact','3d_bg_cta'];
foreach ($imgs as $img) {
    $src = "$basePath/$img.png";
    $dst = "$basePath/$img.webp";
    $im = imagecreatefrompng($src);
    $w = imagesx($im); $h = imagesy($im);
    $nw = 1200; $nh = (int)($h * $nw / $w);
    $resized = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($resized, $im, 0,0,0,0, $nw,$nh,$w,$h);
    imagewebp($resized, $dst, 55);
    imagedestroy($im); imagedestroy($resized);
    echo $img . ': ' . round(filesize($dst)/1024) . " KB\n";
}
echo "Done!\n";
