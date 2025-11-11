<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\Specialty;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Illuminate\Database\Eloquent\Collection;


class SpecialtyService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(Specialty $specialty)
    {
        $this->setModel($specialty);
    }

    public function findSpecialtyById(int $id): ?Specialty
    {
        return $this->find($id);
    }

    public function listSpecialties(array $attributes, bool $export = false): array
    {
        $dbQuery = $this->model->select();

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'name' => 'like',
            'level' => 'like',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);

        $this->applyAddonSorting($dbQuery, $attributes, [
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ]);

        if ($export) {
            return $dbQuery->get();
        }

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20);
    }

    public function storeSpecialty(array $attributes): array
    {
        $specialty = $this->create($attributes);
        return [
            'specialty' => $specialty,
        ];
    }

    public function updateSpecialty(int $id, array $attributes): array
    {
        $specialty = $this->update($attributes, $id);
        return [
            'specialty' => $specialty,
        ];
    }
}
