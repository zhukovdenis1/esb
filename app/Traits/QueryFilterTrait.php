<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait QueryFilterTrait
{
    protected function applySearchFilter(Builder $query, string $value, array $columns, string $tableAlias = null): Builder
    {
        $lowerValue = Str::lower($value);
        $upperValue = Str::upper($value);
        $ucfirstValue = Str::ucfirst($lowerValue);

        return $query->where(function ($subQuery) use ($columns, $lowerValue, $upperValue, $ucfirstValue, $tableAlias) {
            foreach ($columns as $index => $column) {
                $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
                if ($index === 0) {
                    $subQuery->where($fullColumn, 'LIKE', "%{$lowerValue}%")
                        ->orWhere($fullColumn, 'LIKE', "%{$upperValue}%")
                        ->orWhere($fullColumn, 'LIKE', "%{$ucfirstValue}%");
                } else {
                    $subQuery->orWhere($fullColumn, 'LIKE', "%{$lowerValue}%")
                        ->orWhere($fullColumn, 'LIKE', "%{$upperValue}%")
                        ->orWhere($fullColumn, 'LIKE', "%{$ucfirstValue}%");
                }
            }
        });
    }

    protected function applyLikeFilter(Builder $query, string $column, string $value, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        $lowerValue = Str::lower($value);
        $upperValue = Str::upper($value);
        $ucfirstValue = Str::ucfirst($lowerValue);

        return $query->where(function ($subQuery) use ($fullColumn, $lowerValue, $upperValue, $ucfirstValue) {
            $subQuery->where($fullColumn, 'LIKE', "%{$lowerValue}%")
                ->orWhere($fullColumn, 'LIKE', "%{$upperValue}%")
                ->orWhere($fullColumn, 'LIKE', "%{$ucfirstValue}%");
        });
    }

    protected function applyDateFilter(Builder $query, string $column, string $value, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        return $query->whereDate($fullColumn, '=', date('Y-m-d', strtotime($value)));
    }

    protected function applySorting(Builder $query, string $sortBy, string $sortDir = 'asc', array $sortMappings = []): Builder
    {
        $column = $sortMappings[$sortBy] ?? $sortBy;

        return $query->orderBy($column, $sortDir);
    }

    protected function applyExactFilter(Builder $query, string $column, string $value, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        return $query->where($fullColumn, '=', $value);
    }

    protected function applyInFilter(Builder $query, string $column, array $values, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        return $query->whereIn($fullColumn, $values);
    }

    protected function applyRangeFilter(Builder $query, string $column, $min = null, $max = null, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;

        if ($min !== null) {
            $query->where($fullColumn, '>=', $min);
        }

        if ($max !== null) {
            $query->where($fullColumn, '<=', $max);
        }

        return $query;
    }

    protected function applyBooleanFilter(Builder $query, string $column, bool $value, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        return $query->where($fullColumn, '=', $value);
    }

    protected function applyNullFilter(Builder $query, string $column, bool $isNull = true, string $tableAlias = null): Builder
    {
        $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        return $isNull ? $query->whereNull($fullColumn) : $query->whereNotNull($fullColumn);
    }

    protected function applyPagination(Builder $query, int $limit = 20, string $latestColumn = null): array
    {
        if ($latestColumn !== null) {
            $resultItems = $query->latest($latestColumn)->paginate($limit);
        } else {
            $resultItems = $query->latest('id')->paginate($limit);
        }

        if (!$resultItems->hasPages()) {
            $meta = ['meta' => ['total' => $resultItems->total()]];
            $resultItems = $resultItems->items();

            if (!$resultItems) {
                return array_merge(['items' => []], $meta);
            }
        }

        return [
            'items' => $resultItems,
            'meta' => $meta ?? null,
        ];
    }

    /**
     * Case‑insensitive LIKE filter.
     * Usage example: $this->ciLike($query, 'name', $value);
     *
     * @param Builder $query
     * @param string|Expression $column
     * @param string $value
     * @param string|null $tableAlias
     * @return Builder
     */
    protected function ciLike(Builder $query, string|Expression $column, string $value, string|null $tableAlias = null): Builder
    {
        if ($column instanceof Expression) {
            $fullColumn = $column->getValue(DB::connection()->getQueryGrammar());
        } else {
            $fullColumn = $tableAlias ? "{$tableAlias}.{$column}" : $column;
        }

        $needle = Str::lower($value);

        return $query->whereRaw("LOWER({$fullColumn}) LIKE ?", ["%{$needle}%"]);
    }
}
