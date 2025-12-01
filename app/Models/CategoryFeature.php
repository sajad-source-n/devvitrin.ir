<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryFeature extends Model
{
    use HasFactory;

    protected $guarded = [];

    // مقادیر ممکن برای این ویژگی
    public function values(): HasMany
    {
        return $this->hasMany(CategoryFeatureValue::class, 'category_feature_id');
    }

    // ارتباط با product_feature_values
    public function productFeatureValues(): HasMany
    {
        return $this->hasMany(ProductFeatureValue::class, 'category_feature_id');
    }
}
