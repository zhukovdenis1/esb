<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\PracticePlan;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Exception;
use Illuminate\Database\Eloquent\Collection;


class PracticePlanService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(PracticePlan $practicePlan)
    {
        $this->setModel($practicePlan);
    }

    public function findPracticePlanById(int $id): ?PracticePlan
    {
        return $this->find($id);
    }

    public function listPracticePlans(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select()
            ->with(['practiceType', 'group', 'discipline'])
            ->leftJoin('practice_types', 'practice_plans.practice_type_id', '=', 'practice_types.id')
            ->leftJoin('groups', 'practice_plans.group_id', '=', 'groups.id')
            ->leftJoin('disciplines', 'practice_plans.discipline_id', '=', 'disciplines.id')
            ->select('practice_plans.*');

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'practice_type_id' => 'exact',
            'group_id' => 'exact',
            'start_date' => 'date',
            'end_date' => 'date',
            'discipline_id' => 'exact',
            'supervisor' => 'like',
            'organization_supervisor' => 'like',
            'location' => 'like',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);


        $this->applyAddonSorting($dbQuery, $attributes, [
            'id' => 'practice_plans.id',
            'practice_type_name' => 'practice_types.name',
            'group_name' => 'groups.name',
            'start_date' => 'practice_plans.start_date',
            'end_date' => 'practice_plans.end_date',
            'discipline_name' => 'disciplines.name',
            'supervisor' => 'practice_plans.supervisor',
            'organization_supervisor' => 'practice_plans.organization_supervisor',
            'location' => 'practice_plans.location',
            'created_at' => 'practice_plans.created_at',
            'updated_at' => 'practice_plans.updated_at',
            'createdAt' => 'practice_plans.created_at',
            'updatedAt' => 'practice_plans.updated_at',
            'startDate' => 'practice_plans.start_date',
            'endDate' => 'practice_plans.end_date',
        ]);

      if ($export) {
        return $dbQuery->get();
      }

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20);
    }

    public function create(array $attributes): PracticePlan
    {
        $plan = new PracticePlan();

        $plan->fill($attributes);

        $plan->practiceType()->associate($attributes['practice_type_id']);
        $plan->group()->associate($attributes['group_id']);

        if (array_key_exists('discipline_id', $attributes)) {
            $plan->discipline()->associate($attributes['discipline_id']);
        }

        $plan->save();
        $plan->refresh();

        return $plan;
    }

    public function updatePracticePlan(array $attributes, int $id): PracticePlan
    {
        $plan = $this->find($id);

        $plan->fill($attributes);

        $plan->practiceType()->associate($attributes['practice_type_id']);
        $plan->group()->associate($attributes['group_id']);

        if (array_key_exists('discipline_id', $attributes)) {
            $attributes['discipline_id']
                ? $plan->discipline()->associate($attributes['discipline_id'])
                : $plan->discipline()->dissociate();
        }

        $plan->save();
        $plan->refresh();

        return $plan;
    }

}
