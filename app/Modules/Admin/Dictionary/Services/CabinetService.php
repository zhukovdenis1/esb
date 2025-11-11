<?php

namespace App\Modules\Admin\Dictionary\Services;

use App\Models\Cabinet;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Illuminate\Database\Eloquent\Collection;

class CabinetService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;


    public function __construct(Cabinet $cabinet)
    {
        $this->setModel($cabinet);
    }

    public function listCabinets(array $attributes): array
    {
        $dbQuery = $this->model->select();

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'name' => 'like',
            'address_id' => 'exact',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);

        $this->applyAddonSorting($dbQuery, $attributes, [
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ]);

        $dbQuery->with('address');

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20);
    }
}
