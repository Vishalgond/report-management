<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];
    protected $casts = [
        'key' => 'string',
        'value' => 'string',
        'group' => 'string',
    ];
    
    public function scopeSearch($query, $search)
    {
        return $query->where('key', 'like', "%{$search}%")
            ->orWhere('value', 'like', "%{$search}%");
    }
   
    public function scopeKey($query, $key, $operator = '=')
    {
        return $query->where('key', $operator, $key);
    }

    public function scopeValue($query, $value, $operator = '=')
    {
        return $query->where('value', $operator, $value);
    }

    public function getSetting($key)
    {
        return $this->where('key', $key)->first();
    }

    public function scopeGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    // morph to seo management
    public function seo(): MorphOne
    {
        return $this->morphOne(SeoManagement::class, 'seoable');
    }

    // when we call Setting::get() it will return all settings with all keys as columns
    public function getSettings()
    {
        return $this->all()->map(function ($setting) {
            return [
                'key' => $setting->key,
                'value' => $setting->value,
            ];
        })->pluck('value', 'key');
    }


}
