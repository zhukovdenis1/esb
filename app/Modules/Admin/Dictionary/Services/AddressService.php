<?php

namespace App\Modules\Admin\Dictionary\Services;

use App\Models\Address;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Illuminate\Database\Eloquent\Collection;

class AddressService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;
    public function __construct(Address $address)
    {
        $this->setModel($address);
    }

    public function findAddressById(int $id): ?Address
    {
        return $this->find($id);
    }

    public function listAddresses(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select();

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'name' => 'like',
            'address' => 'like',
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
}
