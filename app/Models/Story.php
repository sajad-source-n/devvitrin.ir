<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{

    protected $fillable = [
        'admin_id',
        'title',
        'cover_path',
        'video_path',
        'is_active',
    ];

}
