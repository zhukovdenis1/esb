<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait ServiceAddonTrait {
    use QueryFilterTrait;

    public function applyAddonFilter(
        Builder $dbQuery,
        array   $attributes,
        ?array  $filterableFields
    ): Builder
    {
        foreach ($filterableFields as $field => $meta) {

            if (is_array($meta)) {
                $filterType = $meta['type'] ?? 'exact';
                $column = $meta['column'] ?? $field;
            } else {
                $filterType = $meta;
                $column = $field;
            }

            $value = $attributes['filter'][$field] ?? $attributes[$field] ?? null;
            if ($value === '' || $value === null) {
                continue;
            }

            switch ($filterType) {
                case 'like':
                    $dbQuery = $this->applyLikeFilter($dbQuery, $column, $value);
                    break;
                case 'exact':
                    $dbQuery = $this->applyExactFilter($dbQuery, $column, $value);
                    break;
                case 'boolean':
                    $dbQuery = $this->applyBooleanFilter($dbQuery, $column, $value == '1');
                    break;
                case 'date':
                    $dbQuery = $this->applyDateFilter($dbQuery, $column, $value);
                    break;
                case 'custom':
                    if (isset($meta['callback']) && is_callable($meta['callback'])) {
                        $meta['callback']($dbQuery, $value);
                    }
                    break;
            }
        }

        return $dbQuery;
    }

    protected function applyAddonSorting(Builder $dbQuery, array $attributes, array $sortMappings = [], ?array $default = ['id' => 'DESC']): Builder
    {
        if (isset($attributes['sort_by']) && isset($attributes['sort_dir'])) {
            $dbQuery = $this->applySorting($dbQuery, $attributes['sort_by'], strtolower($attributes['sort_dir']), $sortMappings);
        } elseif ($default) {
            foreach ($default as $key => $value) {
                $dbQuery = $this->applySorting($dbQuery, $key, $value);
            }
        }

        return $dbQuery;
    }
}
