<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryFeatureValue extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function categoryFeature(): BelongsTo
    {
        return $this->belongsTo(CategoryFeature::class, 'category_feature_id');
    }

    public function productFeatureValues(): HasMany
    {
        return $this->hasMany(ProductFeatureValue::class, 'category_feature_value_id');
    }
}
