<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\SessionPlan;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class SessionPlanService extends BaseAdminService
{
    use QueryFilterTrait;

    public function __construct(SessionPlan $sessionPlan)
    {
        $this->setModel($sessionPlan);
    }

    public function findSessionPlanByID(int $id)
    {
        return $this->find($id)->load(['group', 'semester'])->toArray();
    }

    public function create(array $attributes)
    {
        $attributes = $this->normalizeDates($attributes);

        $model = new SessionPlan();

        $model->fill($attributes);
        $model->group()->associate($attributes['group_id']);

        if (isset($attributes['semester_id'])) {
            $model->semester()->associate($attributes['semester_id']);
        }

        $model->save();
        $model->refresh();

        return $model;
    }

    public function updateSessionPlan(array $attributes, int $id)
    {
        $model = $this->find($id);
        if (!$model) {
            return null;
        }

        $attributes = $this->normalizeDates($attributes);

        $model->fill($attributes);

        if (isset($attributes['group_id'])) {
            $model->group()->associate($attributes['group_id']);
        }

        if (isset($attributes['semester_id'])) {
            $model->semester()->associate($attributes['semester_id']);
        }

        $model->save();
        $model->refresh();

        return $model;
    }

    private function normalizeDates(array $attributes): array
    {
        if (!array_key_exists('dates', $attributes)) {
            return $attributes;
        }

        $dates = $attributes['dates'];

        if (is_array($dates)) {
            $dates = array_map(function (array $item) {
                $item['name'] = isset($item['name']) && $item['name'] !== null
                    ? trim((string) $item['name'])
                    : '';

                return $item;
            }, $dates);

            $attributes['dates'] = array_values($dates);
        }

        return $attributes;
    }

    public function listSessionPlans(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select('session_plans.*')
            ->with(['group', 'semester'])
            ->leftJoin('groups', 'session_plans.group_id', '=', 'groups.id')
            ->leftJoin('semesters', 'session_plans.semester_id', '=', 'semesters.id');

        $filterableFields = [
            'id' => 'exact',
            'group_id' => 'exact',
            'semester_id' => 'exact',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];

        foreach ($filterableFields as $field => $filterType) {
            $value = null;

            if (isset($attributes['filter'][$field]) && $attributes['filter'][$field] !== null && $attributes['filter'][$field] !== '') {
                $value = $attributes['filter'][$field];
            } elseif (isset($attributes[$field]) && $attributes[$field] !== null && $attributes[$field] !== '') {
                $value = $attributes[$field];
            }

            if ($value !== null) {
                switch ($filterType) {
                    case 'like':
                        $dbQuery = $this->applyLikeFilter($dbQuery, $field, $value, 'session_plans');
                        break;
                    case 'exact':
                        $dbQuery = $this->applyExactFilter($dbQuery, $field, $value, 'session_plans');
                        break;
                    case 'boolean':
                        $dbQuery = $this->applyBooleanFilter($dbQuery, $field, $value, 'session_plans');
                        break;
                    case 'date':
                        $dbQuery = $this->applyDateFilter($dbQuery, $field, $value, 'session_plans');
                        break;
                }
            }
        }

        if (isset($attributes['sort_by']) && isset($attributes['sort_dir'])) {
            $sortMappings = [
                'id' => 'session_plans.id',
                'group_name' => 'groups.name',
                'semester_number' => 'semesters.number',
                'created_at' => 'session_plans.created_at',
                'updated_at' => 'session_plans.updated_at',
                'createdAt' => 'session_plans.created_at',
                'updatedAt' => 'session_plans.updated_at',
            ];
            $dbQuery = $this->applySorting($dbQuery, $attributes['sort_by'], strtolower($attributes['sort_dir']), $sortMappings);
        }

        return $export
            ? $dbQuery->get()
            : $this->applyPagination($dbQuery, $attributes['limit'] ?? 20);
    }
}
