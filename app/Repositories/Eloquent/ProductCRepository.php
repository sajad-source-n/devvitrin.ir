<?php

namespace App\Repositories\Eloquent;

use App\Models\CategoryFeature;
use App\Models\ProductFeatureValue;
use App\Repositories\Contracts\ProductCRepositoryInterface;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SeoItem;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;


class ProductCRepository implements ProductCRepositoryInterface
{

    public function createProduct(array $data): Product
    {
        $product = Product::create([
            'name' => $data['title'],
            'short_title' => $data['short_title'],
            'short_description' => $data['short_desc'],
            'long_description' => $data['full_desc'],
            'price' => $data['price'],
            'discount' => $data['discount'] ?? 0,
            'discount_duration' => $data['discount_duration']
                ? Carbon::parse($data['discount_duration'])->endOfDay()
                : null,
            'stock' => $data['stock'] ?? 0,
            'category_id' => $data['category'],
            'seller_id' => $data['vendor'] ?? null,
            'featured' => $data['special'],
        ]);

        // Generate unique p_code if not provided
        $product->update([
            'p_code' => $data['p_code'] ?? $this->generateCode(),
        ]);

        return $product;
    }

    public function uploadImages(Product $product, array $photos, string $title, int $coverIndex): void
    {
        $manager = new ImageManager(new Driver());
        $directory = "products/{$product->id}";
        Storage::disk('public')->makeDirectory($directory);

        foreach ($photos as $index => $photo) {
            if (!method_exists($photo, 'getPathname')) continue;

            $filename = Str::slug($title) . '-' . uniqid() . '.webp';
            $isCover = $index === $coverIndex;

            $image = $manager->read($photo->getPathname())
                ->resize(800, 800, fn($constraint) => $constraint->aspectRatio())
                ->encode(new WebpEncoder(quality: 85));

            $path = "{$directory}/{$filename}";
            Storage::disk('public')->put($path, (string)$image);

            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'is_cover' => $isCover,
            ]);
        }
    }

    public function createSeo(Product $product, array $seo): void
    {
        SeoItem::create([
            'ref_id' => $product->id,
            'type' => 'product',
            'meta_title' => $seo['meta_title'],
            'meta_description' => $seo['meta_desc'],
            'slug' => $seo['slug'],
        ]);
    }

    private function generateCode(): string
    {
        $prefix = config('project.code', 'PRJ');

        do {
            $code = $prefix . '-' . mt_rand(100000, 999999);
        } while (Product::where('p_code', $code)->exists());

        return $code;
    }

    public function getProductByCode(string $code)
    {
        return Product::where('p_code', $code)->firstOrFail();
    }

    public function getCategoryFeaturesWithValues(int $categoryId)
    {
        return CategoryFeature::with('values')
            ->where('category_id', $categoryId)
            ->get();
    }

    public function getExistingFeatureValue(int $productId, int $featureId)
    {
        return ProductFeatureValue::where('product_id', $productId)
            ->where('category_feature_id', $featureId)
            ->first();
    }


    public function updateOrCreateFeatureValue(int $productId, int $featureId, int $valueId)
    {
        return ProductFeatureValue::updateOrCreate(
            [
                'product_id' => $productId,
                'category_feature_id' => $featureId,
            ],
            [
                'category_feature_value_id' => $valueId,
            ]
        );
    }
}

