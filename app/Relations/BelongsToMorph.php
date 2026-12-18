<?php

namespace App\Relations;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BelongsToMorph extends BelongsTo
{
    /**
     * The expected polymorphic type.
     *
     * @var string
     */
    protected $expectedMorphClass;

    /**
     * The column that stores the polymorphic type.
     *
     * @var string
     */
    protected $morphTypeColumn;

    /**
     * Set the expected morph class.
     *
     * @param  string  $expectedMorphClass
     * @return $this
     */
    public function setExpectedMorphClass(string $expectedMorphClass)
    {
        $this->expectedMorphClass = $expectedMorphClass;
        return $this;
    }

    /**
     * Set the morph type column name.
     *
     * @param  string  $column
     * @return $this
     */
    public function setMorphTypeColumn(string $column)
    {
        $this->morphTypeColumn = $column;
        return $this;
    }

    /**
     * Get the related model for lazy loading.
     *
     * Returns null if the parent's stored morph type does not match.
     *
     * @return mixed
     */
    public function getResults()
    {
        if ($this->parent->getAttribute($this->morphTypeColumn) !== $this->expectedMorphClass) {
            return null;
        }
        return parent::getResults();
    }

    /**
     * Match eagerly loaded results to their parents.
     *
     * Only assign a result when the parent's morph type matches.
     *
     * @param  array  $models
     * @param  \Illuminate\Support\Collection  $results
     * @param  string  $relation
     * @return array
     */
    public function match(array $models, $results, $relation)
    {
        $relation = $this->getRelationName();
        $dictionary = [];
        foreach ($results as $result) {
            $dictionary[$result->getAttribute($this->ownerKey)] = $result;
        }
        foreach ($models as $model) {
            if ($model->getAttribute($this->morphTypeColumn) === $this->expectedMorphClass) {
                $key = $model->getAttribute($this->foreignKey);
                $model->setRelation($relation, $dictionary[$key] ?? null);
            } else {
                $model->setRelation($relation, null);
            }
        }
        return $models;
    }
}