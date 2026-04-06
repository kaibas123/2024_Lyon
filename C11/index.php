<?php

$src = imagecreatefromjpeg("original.jpg") ?? imagecreatefrompng("original.png");
[$sx, $sy] = [imagesx($src), imagesy($src)];
$img = imagecreatetruecolor($sx, $sy);

$size = $_GET['cell_size'] ?? 50;
[$cx, $cy] = [ceil($sx / $size), ceil($sy / $size)];

for ($ix = 0; $ix < $cx; $ix++) {
    for ($iy = 0; $iy < $cy; $iy++) {
        $sum = [0, 0, 0];
        $count = 0;

        $now = [$ix * $size, $iy * $size];
        $max = [min($now[0] + $size, $sx), min($now[1] + $size, $sy)];

        for ($x = $now[0]; $x < $max[0]; $x++) {
            for ($y = $now[1]; $y < $max[1]; $y++) {
                $colorIdx = imagecolorat($src, $x, $y);
                $color = imagecolorsforindex($src, $colorIdx);

                $sum[0] += $color['red'];
                $sum[1] += $color['green'];
                $sum[2] += $color['blue'];
                $count++;
            }
        }

        $avg = [round($sum[0] / $count), round($sum[1] / $count), round($sum[2] / $count)];
        $avgColor = imagecolorallocate($img, $avg[0], $avg[1], $avg[2]);

        imagefilledrectangle($img, $now[0], $now[1], $max[0], $max[1], $avgColor);
    }
}

header("Content-Type: image/png");
imagepng($img);

imagedestroy($src);
imagedestroy($img);