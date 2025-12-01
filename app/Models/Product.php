<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_cover', true)
            ->where('size', 'large');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function seo(): HasOne
    {

        return $this->hasOne(SeoItem::class, 'ref_id')->where('type', 'product');
    }

    public function features(): HasMany
    {

        return $this->hasMany(ProductFeatureValue::class, 'product_id')
            ->with(['categoryFeature', 'categoryFeatureValue']);
    }
}
