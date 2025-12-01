<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductFeatureValue extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }


    public function categoryFeature(): BelongsTo
    {
        return $this->belongsTo(CategoryFeature::class);
    }

    public function categoryFeatureValue(): BelongsTo
    {
        return $this->belongsTo(CategoryFeatureValue::class);
    }
}
