<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeoItem extends Model
{
use HasFactory, SoftDeletes;

protected $guarded = [];

public function product()
{
return $this->belongsTo(Product::class, 'ref_id')
->where('type', 'product');
}

public function seoable()
{
return $this->morphTo(__FUNCTION__, 'type', 'ref_id');
}
}
