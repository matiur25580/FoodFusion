<?php
declare(strict_types=1);

/**
 * Reject images whose declared dimensions could cause excessive processing or
 * memory use, even when their compressed upload is below the byte-size limit.
 */
function app_image_dimensions_are_safe(array $imageInfo): bool
{
    $width = $imageInfo[0] ?? null;
    $height = $imageInfo[1] ?? null;

    if (!is_int($width) || !is_int($height) || $width < 1 || $height < 1) {
        return false;
    }

    $maxWidth = 6000;
    $maxHeight = 6000;
    $maxPixels = 25000000;

    return $width <= $maxWidth &&
        $height <= $maxHeight &&
        ($width * $height) <= $maxPixels;
}
