<?php

namespace App\Traits\ModelTraits;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

trait HasQueryHelper
{
    /**
     * Conditionally applies eager loading relations to the query based on request parameters.
     *
     * This method iterates over each condition where the key represents a request parameter 
     * and the value represents the relationship(s) to be loaded. If the specified request parameter 
     * exists, it applies the corresponding relationship(s) using the "with" method on the query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query The query builder instance.
     * @param \Illuminate\Http\Request $request The current HTTP request.
     * @param array $conditions An associative array where keys are request parameter names and
     *                          values are the relationships to be eager loaded when the parameter exists.
     *
     * @return void
     */

    private static function applyConditionalWith(Builder $query, Request $request, array $conditions): void
    {
        foreach ($conditions as $key => $relations) { 
            $query->when($request->has($key), fn($q) => $q->with($relations));
        }
    }
    
    private static function applyEagerLoadWithFilters(Builder $query, Request $request, array $conditions): void
    {
        foreach ($conditions as $key => $relationWithConditions) {
            $query->when($request->has($key), function ($q) use ($relationWithConditions) {
                if (is_array($relationWithConditions)) {
                    foreach ($relationWithConditions as $relation => $conditions) {
                        if (is_array($conditions)) {
                            $q->with([$relation => function ($query) use ($conditions) {
                                foreach ($conditions as $column => $value) {
                                    $condition = is_array($value) ? $value : ['column' => $column, 'operator' => '=', 'value' => $value];
                                    $query->where($condition['column'], $condition['operator'], $condition['value']);
                                }
                            }]);
                        } else {
                            $q->with($relationWithConditions); // Handle simple eager loading
                        }
                    }
                } else {
                    $q->with($relationWithConditions); // Handle simple eager loading
                }
            });
        }
    }

    /**
     * Applies the select clause to the query builder based on the provided request.
     *
     * This method checks whether the 'select' parameter is present in the request. If it exists,
     * the parameter is split into an array using commas as delimiters, each field is trimmed, and
     * duplicate values are removed. The resulting list of fields is then used to adjust the query's select clause.
     *
     * @param Builder $query   The query builder instance that will be modified.
     * @param Request $request The HTTP request containing parameters, including the optional 'select' parameter.
     */
    private static function applySelect(Builder $query, Request $request): void
    {
        if ($request->filled('select')) {
            $select = array_map('trim', explode(',', $request->input('select')));
            $query->select(array_unique($select));
        }
    }


    /**
     * Applies a WHERE IN clause to the query based on the request input.
     *
     * Checks if the provided request key is filled and, if so, adds a "whereIn" constraint
     * to the query using the specified column and the value retrieved from the request.
     *
     * @param Builder $query  The query builder instance to modify.
     * @param Request $request The current HTTP request containing potential filtering input.
     * @param string  $column  The database column to apply the WHERE IN condition.
     * @param string  $key     The key in the request that holds the desired values for the condition.
     *
     * @return void
     */
    private function applyWhereIn(Builder $query, Request $request, string $column, string $key): void
    {
        $query->when($request->filled($key), fn($q) => $q->whereIn($column, $request->input($key)));
    }


    /**
     * Apply a "where" clause to the query builder using a value from the request.
     *
     * This method adds a "where" condition to the query only if the value associated with
     * the provided key in the request is truthy. It retrieves the input for the specified key,
     * and if present (not defaulting to 0), it constrains the query to records where the column
     * (named after the key) equals the input value.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query   The query builder instance.
     * @param \Illuminate\Http\Request                $request The current HTTP request instance.
     * @param string                                  $key     The key used to access the input value from the request.
     *
     * @return void
     */
    private function applyWhere(Builder $query, Request $request, string $key): void
    {
        $query->when($request->input($key, 0), fn($q, $value) => $q->where($key, $value));
    }


    /**
     * Applies a "LIKE" filter to the query based on a request input.
     *
     * This method checks the request input for the specified key, and if a truthy value is found,
     * it appends a "LIKE" condition to the query with wildcards on both sides of the input value.
     * The condition is only added when the input value is provided, leaving the query unchanged otherwise.
     *
     * @param \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder $query   The query builder instance.
     * @param \Illuminate\Http\Request                                                 $request The request instance containing input parameters.
     * @param string                                                                   $key     The input key and database column to apply the filter.
     *
     * @return void
     */
    private function applyWhereLike(Builder $query, Request $request, string $key): void
    {
        $query->when($request->input($key, 0), fn($q, $value) => $q->where($key, 'like', '%' . $value . '%'));
    }

    
    /**
     * Apply an ordering clause to the given query based on the request parameter.
     *
     * This method checks if the request contains a value for the provided key. If a truthy value is found,
     * it applies an "ORDER BY" clause to the query using the specified column and the provided ordering value (e.g., ASC or DESC).
     *
     * @param Builder $query   The query builder instance to which the order by clause will be applied.
     * @param Request $request The HTTP request instance containing potential ordering parameters.
     * @param string  $column  The column name on which to apply the order by clause.
     * @param string  $key     The key in the request whose value determines the order direction.
     *
     * @return void
     */
    private function applyOrderBy(Builder $query, Request $request, string $column, string $key): void
    {
        $query->when($request->input($key, 0), fn($q, $value) => $q->orderBy($column, $value));
    }


    /**
     * Applies a search filter to the query based on the provided request parameter.
     *
     * When the request contains a 'search' input, this function iterates over the specified columns
     * and adds OR conditions to the query. Each condition checks if the column contains the search term
     * using a 'like' operator.
     *
     * @param Builder $query   The query builder instance to which the search conditions are applied.
     * @param Request $request The HTTP request instance containing potential search input.
     * @param array   $columns An array of column names where the search filter should be applied.
     *
     * @return void
     */
    private function applySearch(Builder $query, Request $request, array $columns): void
    {
        $query->when($request->filled('search'), function ($q) use ($request, $columns) {
            $search = $request->input('search');
            $q->where(function ($query) use ($search, $columns) {
                foreach ($columns as $column) {
                    $query->orWhere($column, 'like', '%' . $search . '%');
                }
            });
        });
    }
}