<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function paginateWithRelations(int $perPage = 10): LengthAwarePaginator;

    public function deleteById(int $id): bool;

    public function getProductByCode(string $p_code);

    public function getCategoryFeaturesWithValues(int $category_id): Collection;

    public function getExistingFeatureValue(int $product_id, int $feature_id);

    public function updateOrCreateFeatureValue(int $product_id, int $feature_id, int $value_id);

    public function findByCode(string $code): ?Product;

    public function updateProduct(Product $product, array $data): bool;

    public function updateSeo(Product $product, array $seo): void;

    public function saveImages(Product $product, array $photos, string $title, ?string $coverIndex = null): void;

    public function deleteImage(int $imageId): bool;

    public function setCoverImage(Product $product, string $coverKey): void;

    public function finalPrice(float $price, ?float $discount = null): float;

    public function getByCode(string $p_code): Product;

    public function updateContent(Product $product, array $data): bool;

}
