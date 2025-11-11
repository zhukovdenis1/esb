<?php

namespace App\Modules\Admin\Dictionary\Services;

use App\Modules\Admin\Announce\Interfaces\DataTransfer\AnnounceTypeServiceInterface;
use App\Models\AnnounceType;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use Exception;
use Illuminate\Database\Eloquent\Collection;


class AnnounceTypeService extends BaseAdminService implements AnnounceTypeServiceInterface
{
    use QueryFilterTrait;


    public function __construct(AnnounceType $announceType)
    {
        $this->setModel($announceType);
    }

    public function listAnnounceTypes(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select();

        if (array_key_exists('id', $attributes)) {
            $this->applyLikeFilter($dbQuery, 'id', $attributes['id']);
        }

        if (array_key_exists('name', $attributes)) {
            $this->applyLikeFilter($dbQuery, 'name', $attributes['name']);
        }

        if (array_key_exists('sort_by', $attributes)) {
            $sortMappings = [
                'name' => 'announce_types.name',
                'id' => 'announce_types.id',
                'createdAt' => 'announce_types.created_at',
            ];
            $sortBy = $attributes['sort_by'];
            $sortDir = $attributes['sort_dir'] ?? 'asc';
            $this->applySorting($dbQuery, $sortBy, $sortDir, $sortMappings);
        }

        if ($export) {
            return $dbQuery->get();
        }

        return $this->applyPagination($dbQuery, $attributes['limit'] ?? 20);
    }

    public function getAllAnnounceTypes(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model::all();
    }

    public function findAnnounceTypeById(int $id): AnnounceType|null
    {
        return $this->find($id);
    }
}
