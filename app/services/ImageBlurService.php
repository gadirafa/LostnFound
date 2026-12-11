<?php

namespace App\Services;

class ImageBlurService
{
    public function blur($sourcePath, $destinationPath)
    {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $info = getimagesize($sourcePath);

        if (!$info) {
            return false;
        }

        if ($info['mime'] == 'image/jpeg') {
            $image = imagecreatefromjpeg($sourcePath);
        } elseif ($info['mime'] == 'image/png') {
            $image = imagecreatefrompng($sourcePath);
        } else {
            return false;
        }

        if (!$image) {
            return false;
        }

        // Perkecil gambar agar proses blur lebih ringan
        $width = imagesx($image);
        $height = imagesy($image);

        $maxSize = 800;

        if ($width > $maxSize || $height > $maxSize) {
            $ratio = min($maxSize / $width, $maxSize / $height);

            $newWidth = (int) ($width * $ratio);
            $newHeight = (int) ($height * $ratio);

            $resized = imagescale($image, $newWidth);

            if ($resized) {
                imagedestroy($image);
                $image = $resized;
            }
        }

        // Efek pixelation agar tulisan sulit dibaca
            $width = imagesx($image);
            $height = imagesy($image);

            $smallWidth = max(1, (int) ($width / 15));
            $smallHeight = max(1, (int) ($height / 15));

            $smallImage = imagescale($image, $smallWidth, $smallHeight);

            if ($smallImage) {
                $pixelated = imagescale($smallImage, $width, $height);

                if ($pixelated) {
                    imagedestroy($image);
                    $image = $pixelated;
                }

                imagedestroy($smallImage);
            }

            // Gaussian blur tambahan
            for ($i = 0; $i < 5; $i++) {
                imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);
            }

        $folder = dirname($destinationPath);

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if ($info['mime'] == 'image/jpeg') {
            $result = imagejpeg($image, $destinationPath, 85);
        } else {
            imagealphablending($image, false);
            imagesavealpha($image, true);
            $result = imagepng($image, $destinationPath);
        }

        imagedestroy($image);

        return $result;
    }
}
