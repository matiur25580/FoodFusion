<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Online-Food-Ordering-System-in-PHP-main/connection/image_upload.php';

function assert_image_upload_condition(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

assert_image_upload_condition(app_image_dimensions_are_safe([0 => 1920, 1 => 1080]), 'A standard 1080p image should be accepted.');
assert_image_upload_condition(app_image_dimensions_are_safe([0 => 6000, 1 => 4000]), 'An image at the configured 24-megapixel boundary should be accepted.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => 0, 1 => 1080]), 'An image with zero width must be rejected.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => 1920, 1 => 0]), 'An image with zero height must be rejected.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => -1, 1 => 1080]), 'An image with a negative width must be rejected.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => 6001, 1 => 1]), 'An image wider than 6000 pixels must be rejected.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => 1, 1 => 6001]), 'An image taller than 6000 pixels must be rejected.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => 6000, 1 => 5000]), 'An image exceeding the 25-megapixel processing budget must be rejected.');
assert_image_upload_condition(!app_image_dimensions_are_safe([0 => '1920', 1 => '1080']), 'Non-integer image dimensions must be rejected.');

fwrite(STDOUT, "Image upload dimension security checks passed.\n");
