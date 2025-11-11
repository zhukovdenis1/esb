<?php

namespace App\Modules\Admin\Dictionary\Services;

use App\Models\DisciplinePrefix;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;

class DisciplinePrefixService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(DisciplinePrefix $disciplinePrefix)
    {
        $this->setModel($disciplinePrefix);
    }

    public function listDisciplinePrefixes(array $attributes): array
    {
        $dbQuery = $this->model->select();

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'name' => 'like',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);

        $this->applyAddonSorting($dbQuery, $attributes, [
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ]);

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20);
    }
}
