<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\Faculty;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Exception;
use Illuminate\Database\Eloquent\Collection;


class FacultyService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(Faculty $faculty)
    {
        $this->setModel($faculty);
    }

    public function findFacultyById(int $id): ?Faculty
    {
        return $this->find($id);
    }

    public function listFaculties(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select();

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'name' => 'like',
            'decan' => 'like',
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

    public function storeFaculty(array $attributes): array
    {
        $faculty = $this->create($attributes);
        return [
            'faculty' => $faculty,
        ];
    }

    public function updateFaculty(int $id, array $attributes): array
    {
        $faculty = $this->update($attributes, $id);
        return [
            'faculty' => $faculty,
        ];
    }
}
