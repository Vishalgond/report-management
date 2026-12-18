<?php

namespace App\Traits\ModelTraits;

use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasMeta
{
     protected array $metaCache = [];
     protected static $bootedMeta = false;

     public function meta(): HasMany
     {
          $metaModel = property_exists($this, 'metaModel') ? $this->metaModel : \App\Models\UserMeta::class;
          return $this->hasMany($metaModel);
     }

     public function getMeta($key)
     {
          if (isset($this->metaCache[$key])) {
               return $this->metaCache[$key]['meta_value'] ?? null;
          }
          $meta = $this->meta()->where('meta_key', $key)->first();
          $this->metaCache[$key] = $meta;
          return $meta->meta_value ?? null;
     }

     private function getKeyToSave(string $key): string
     {
          return (strpos($key, 'meta_') === 0) ? substr($key, 5) : $key;
     }

     public function setMeta($key, $value)
     {
          $keyToSave = $this->getKeyToSave($key);
          // Clear cache
          unset($this->metaCache[$key]);
          return $this->meta()->updateOrCreate(['meta_key' => $keyToSave], ['meta_value' => $value]);
     }

     public function deleteMeta($key)
     {
          // Clear cache
          unset($this->metaCache[$key]);
          return $this->meta()->where('meta_key', $key)->delete();
     }

     public function hasMeta($key): bool
     {
          return $this->getMeta($key) !== null;
     }

     public function setBulkMeta(array $metaData): void
     {
          foreach ($metaData as $key => $value) {
               $keyToSave = $this->getKeyToSave($key);
               unset($this->metaCache[$key]);
               $this->meta()->updateOrCreate(['meta_key' => $keyToSave], ['meta_value' => $value]);
          }
     }

     // Override setRelation to update metaCache when meta is eager loaded
     public function setRelation($relation, $models)
     {
          $instance = parent::setRelation($relation, $models);
          if ($relation === 'meta' && $models) {
               $this->metaCache = $models->keyBy('meta_key')->all();
          }
          return $instance;
     }

     /**
      * Scope a query to include meta data.
      *
      * @param \Illuminate\Database\Eloquent\Builder $query
      * @return \Illuminate\Database\Eloquent\Builder
      */
     public function scopeWithMeta($query)
     {
         $model = $query->getModel();
         $foreignKey = $model->getForeignKey();
     
         return $query->addSelect([
             'meta_data' => \App\Models\UserMeta::selectRaw(
                 "JSON_EXTRACT(
                     JSON_OBJECTAGG(
                         meta_key,
                         CASE
                             WHEN JSON_VALID(meta_value)
                                 THEN CAST(meta_value AS JSON)
                             ELSE CAST(JSON_QUOTE(meta_value) AS JSON)
                         END
                     ),
                     '$'
                 )"
             )->whereColumn($foreignKey, $model->getTable().'.id')
         ]);
     }
     
     /**
      * Scope a query to include meta data.
      *
      * @param \Illuminate\Database\Eloquent\Builder $query
      * @param bool $bootedMeta
      * @return \Illuminate\Database\Eloquent\Builder
      */
     public function scopeBootMeta($query, $bootedMeta = true)
     {
         self::$bootedMeta = $bootedMeta;
         return $query;
     }
 
     /**
      * Get the meta cache.
      *
      * @return array
      */
     public function getMetaCache(): array
     {
          return $this->metaCache;
     }

     /**
      * Merge meta attributes into the model after retrieval if $bootedMeta is true.
      * @return void
      */
      protected static function booted()
      {
           static::retrieved(function ($user) {
                if (self::$bootedMeta) {  
                     foreach ($user->meta as $meta) {
                          $user->setAttribute('meta_' . $meta->meta_key, $meta->meta_value);
                     }
                     unset($user->meta);
                }
           });
      }
}
