<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SeoItem;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\ProductFeatureValue;
use App\Models\CategoryFeature;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginateWithRelations(int $perPage = 10): LengthAwarePaginator
    {
        return Product::with(['category', 'seller', 'coverImage'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function deleteById(int $id): bool
    {
        $product = Product::findOrFail($id);
        return (bool)$product->delete();
    }


    public function getProductByCode(string $p_code)
    {
        return Product::where('p_code', $p_code)->firstOrFail();
    }

    public function getCategoryFeaturesWithValues(int $category_id): Collection
    {
        return CategoryFeature::where('category_id', $category_id)
            ->with('values')
            ->get();
    }

    public function getExistingFeatureValue(int $product_id, int $feature_id)
    {
        return ProductFeatureValue::where('product_id', $product_id)
            ->where('category_feature_id', $feature_id)
            ->first();
    }

    public function updateOrCreateFeatureValue(int $product_id, int $feature_id, int $value_id)
    {
        return ProductFeatureValue::updateOrCreate(
            [
                'product_id' => $product_id,
                'category_feature_id' => $feature_id,
            ],
            [
                'category_feature_value_id' => $value_id,
            ]
        );
    }

    protected ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());

    }

    public function findByCode(string $code): ?Product
    {
        return Product::where('p_code', $code)->with(['seo', 'images'])->first();
    }

    public function updateProduct(Product $product, array $data): bool
    {
        return $product->update([
            'name' => $data['title'],
            'short_title' => $data['short_title'],
            'short_description' => $data['short_desc'],
            'long_description' => $data['full_desc'],
            'price' => $data['price'],
            'discount' => $data['discount'],
            'featured' => $data['special'],
            'discount_duration' => $data['discount_duration'],
            'stock' => $data['stock'],
            'category_id' => $data['category'],
            'seller_id' => $data['vendor'],
        ]);
    }

    public function updateSeo(Product $product, array $seo): void
    {
        if ($product->seo) {
            $product->seo->update([
                'meta_title' => $seo['meta_title'],
                'meta_description' => $seo['meta_desc'],
                'slug' => $seo['slug'],
            ]);
        } else {
            SeoItem::create([
                'meta_title' => $seo['meta_title'],
                'meta_description' => $seo['meta_desc'],
                'slug' => $seo['slug'],
                'seoable_id' => $product->id,
                'seoable_type' => Product::class,
            ]);
        }
    }

    public function saveImages(Product $product, array $photos, string $title, ?string $coverIndex = null): void
    {
        foreach ($photos as $index => $photo) {
            if (!($photo instanceof UploadedFile)) continue;

            $filename = Str::slug($title) . '-' . ($index + 1);
            $isCover = $coverIndex === 'new-' . $index;

            // اگر این عکس کاور جدید است، کاورهای قبلی را ریست کن
            if ($isCover) {
                ProductImage::where('product_id', $product->id)->update(['is_cover' => false]);
            }

            $this->saveResizedImage($photo, $product->id, $filename, $isCover);
        }
    }


    protected function saveResizedImage(UploadedFile $file, int $productId, string $filename, bool $isCover): void
    {
        $sizes = [
            'large' => 1000,
            'medium' => 500,
            'small' => 250,
        ];

        $baseDir = public_path("uploads/products/{$productId}");
        if (!is_dir($baseDir)) mkdir($baseDir, 0755, true);

        foreach ($sizes as $folder => $width) {
            $dir = "{$baseDir}/{$folder}";
            if (!is_dir($dir)) mkdir($dir, 0755, true);

            $image = $this->imageManager->read($file)->scale($width, null);
            $path = "{$dir}/{$filename}.webp";

            $image->encode(new WebpEncoder(quality: 85))->save($path);

            ProductImage::create([
                'product_id' => $productId,
                'path' => "uploads/products/{$productId}/{$folder}/{$filename}.webp",
                'size' => $folder,
                'is_cover' => $isCover && $folder === 'large',
            ]);
        }
    }

    public function deleteImage(int $imageId): bool
    {
        $image = ProductImage::find($imageId);
        if (!$image) return false;

        $filename = pathinfo($image->path, PATHINFO_FILENAME);
        $productFolder = dirname(dirname($image->path));
        $sizes = ['large', 'medium', 'small'];

        foreach ($sizes as $size) {
            $filePath = public_path("{$productFolder}/{$size}/{$filename}.webp");
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        return ProductImage::where('product_id', $image->product_id)
                ->whereRaw("path LIKE ?", ["%/{$filename}.webp"])
                ->delete() > 0;
    }

    public function setCoverImage(Product $product, string $coverKey): void
    {
        if (!str_starts_with($coverKey, 'old-')) return;

        $coverId = (int)str_replace('old-', '', $coverKey);
        ProductImage::where('product_id', $product->id)->update(['is_cover' => false]);
        ProductImage::where('id', $coverId)->update(['is_cover' => true]);
    }


    public function finalPrice(float $price, ?float $discount = null): float
    {
        $discount = $discount ?? 0;
        $final = $price - ($price * ($discount / 100));
        return max($final, 0);
    }

    public function getByCode(string $p_code): Product
    {
        return Product::where('p_code', $p_code)->firstOrFail();
    }

    public function updateContent(Product $product, array $data): bool
    {
        return $product->update([
            'short_description' => $data['short_description'] ?? $product->short_description,
            'long_description' => $data['long_description'] ?? $product->long_description,
        ]);
    }




}

