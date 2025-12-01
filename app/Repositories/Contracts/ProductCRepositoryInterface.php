<?php

namespace App\Repositories\Contracts;

use App\Models\Product;

interface ProductCRepositoryInterface
{
    public function createProduct(array $data): Product;

    public function uploadImages(Product $product, array $photos, string $title, int $coverIndex): void;

    public function createSeo(Product $product, array $seo): void;

    public function getProductByCode(string $code);

    public function getCategoryFeaturesWithValues(int $categoryId);

    public function getExistingFeatureValue(int $productId, int $featureId);

    public function updateOrCreateFeatureValue(int $productId, int $featureId, int $valueId);

}
