<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get the correct image source path
     */
    public static function getImageSrc($image, $fallback = 'assets/Design-Summit-web-template.png')
    {
        if (!$image) {
            return asset($fallback);
        }

        if (strpos($image, 'http') === 0) {
            return $image;
        }

        if (strpos($image, 'assets/') === 0) {
            return asset($image);
        }

        return asset('storage/' . $image);
    }
}
