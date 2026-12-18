<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoManagement extends Model
{
    
    protected $table = 'seo_management';
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'keywords',
        'image',
        'social_title',
        'social_description',
    ];

    protected $casts = [
        'keywords' => 'array',
        'image' => 'string',
        'social_title' => 'string',
        'social_description' => 'string',
    ];

    

}