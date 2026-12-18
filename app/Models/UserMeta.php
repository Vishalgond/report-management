<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMeta extends Model
{
    protected $fillable = [
        'user_id',
        'meta_key',
        'meta_value',
    ];

    protected function casts(): array
    {
        return [
            'meta_value' => 'array',
        ];
    }



    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
