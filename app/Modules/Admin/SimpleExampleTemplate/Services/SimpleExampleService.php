<?php

namespace App\Modules\Admin\SimpleExampleTemplate\Services;

use App\Models\SimpleExample;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;

class SimpleExampleService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(SimpleExample $simpleExample)
    {
        $this->setModel($simpleExample);
    }

    public function listSimpleExamples(array $attributes): array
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
