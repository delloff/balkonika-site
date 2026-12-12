<?php
// Разовая оптимизация картинок темы: max 1200px по ширине, JPEG q82.
// Запуск из корня проекта: php tools/optimize-images.php
ini_set('memory_limit', '512M');
$root = __DIR__ . '/..';
$dirs = [
    $root . '/theme/assets/images/services',
    $root . '/theme/assets/images/demo',
];
$maxW = 1200;
$quality = 82;
$n = 0; $beforeSum = 0; $afterSum = 0;

function load_img(string $file, int $type) {
    switch ($type) {
        case IMAGETYPE_JPEG: return @imagecreatefromjpeg($file);
        case IMAGETYPE_PNG:  return @imagecreatefrompng($file);
        case IMAGETYPE_WEBP: return @imagecreatefromwebp($file);
        case IMAGETYPE_GIF:  return @imagecreatefromgif($file);
        case IMAGETYPE_BMP:  return @imagecreatefrombmp($file);
        case IMAGETYPE_AVIF: return function_exists('imagecreatefromavif') ? @imagecreatefromavif($file) : false;
    }
    return false;
}

foreach ($dirs as $dir) {
    foreach (glob($dir . '/*.jpg') as $file) {
        $before = filesize($file);
        $info = @getimagesize($file);
        if (!$info) { echo "skip (not image): " . basename($file) . "\n"; continue; }
        [$w, $h, $type] = $info;

        $src = load_img($file, $type);

        // CMYK-JPEG GD не читает — пробуем Imagick
        if (!$src && $type === IMAGETYPE_JPEG && class_exists('Imagick')) {
            try {
                $im = new Imagick($file);
                $im->setImageColorspace(Imagick::COLORSPACE_SRGB);
                $im->setImageFormat('jpeg');
                $tmp = $file . '.tmp.jpg';
                $im->writeImage($tmp);
                $im->clear();
                $src = @imagecreatefromjpeg($tmp);
                @unlink($tmp);
            } catch (Throwable $e) { $src = false; }
        }

        if (!$src) {
            echo "skip (decode type=" . image_type_to_extension($type, false)
               . " channels=" . ($info['channels'] ?? '-') . "): " . basename($file) . "\n";
            continue;
        }

        // белый фон под прозрачность
        $canvas = imagecreatetruecolor(imagesx($src), imagesy($src));
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $src, 0, 0, 0, 0, imagesx($src), imagesy($src));
        imagedestroy($src);
        $src = $canvas;

        $w = imagesx($src); $h = imagesy($src);
        if ($w > $maxW) {
            $nw = $maxW; $nh = (int)round($h * $maxW / $w);
            $dst = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }
        imagejpeg($src, $file, $quality);
        imagedestroy($src);
        clearstatcache(true, $file);
        $after = filesize($file);
        $n++; $beforeSum += $before; $afterSum += $after;
        printf("%-36s %6d KB -> %5d KB\n", basename($file), round($before / 1024), round($after / 1024));
    }
}
printf("\nГотово: %d файлов, %.1f MB -> %.1f MB\n", $n, $beforeSum / 1048576, $afterSum / 1048576);