<?php

namespace App\Traits;

use App\Models\ProductImage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

trait Making
{
    private function saveResizedImage($photo, int $productId, string $filename, bool $isCover = false): void
    {
        $sizes = config('image_sizes.products', [
            'large' => ['width' => 800, 'height' => 600],
            'medium' => ['width' => 500, 'height' => 375],
            'small' => ['width' => 100, 'height' => 75],
        ]);

        $manager = new ImageManager(new Driver());

        foreach ($sizes as $sizeName => $dimensions) {
            $width = $dimensions['width'];
            $height = $dimensions['height'];

            $folder = "products/{$productId}/{$sizeName}";
            $path = "{$folder}/{$filename}.webp";

            $image = $manager->read($photo->getRealPath());

            // ایجاد بوم با ابعاد مورد نظر
            $canvas = $manager->create($width, $height);

            // تغییر سایز تصویر با حفظ نسبت
            $image->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // قرار دادن تصویر در مرکز بوم
            $canvas->place(
                $image,
                'center',
                (int)(($width - $image->width()) / 2),
                (int)(($height - $image->height()) / 2)
            );

            $encoded = $canvas->encode(new WebpEncoder(90));
            $savePath = public_path($path);

            if (!file_exists(dirname($savePath))) {
                mkdir(dirname($savePath), 0777, true);
            }

            file_put_contents($savePath, (string)$encoded);

            ProductImage::create([
                'product_id' => $productId,
                'path' => $path,
                'is_cover' => $isCover && $sizeName === 'large',
                'size' => $sizeName,
            ]);
        }
    }

}
