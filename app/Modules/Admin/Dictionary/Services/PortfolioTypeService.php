<?php

namespace App\Modules\Admin\Dictionary\Services;

use App\Models\PortfolioType;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;

class PortfolioTypeService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(PortfolioType $portfolioType)
    {
        $this->setModel($portfolioType);
    }

    public function listPortfolioTypes(array $attributes): array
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
