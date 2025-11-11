<?php

namespace App\Modules\Admin\Group\Services;

use App\Models\EducationProfile;
use App\Services\BaseAdminService;
use App\Traits\QueryFilterTrait;
use App\Traits\ServiceAddonTrait;
use Exception;
use Illuminate\Database\Eloquent\Collection;


class EducationProfileService extends BaseAdminService
{
    use QueryFilterTrait;
    use ServiceAddonTrait;

    public function __construct(EducationProfile $educationProfile)
    {
        $this->setModel($educationProfile);
    }

    public function findEducationProfileById(int $id): ?EducationProfile
    {
        return $this->find($id);
    }

    public function listEducationProfiles(array $attributes, bool $export = false): array|Collection
    {
        $dbQuery = $this->model->select();

        $this->applyAddonFilter($dbQuery, $attributes, [
            'id' => 'exact',
            'name' => 'like',
            'is_active' => 'exact',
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

    public function storeEducationProfile(array $attributes): array
    {
        $educationProfile = $this->create($attributes);
        return [
            'educationProfile' => $educationProfile,
        ];
    }

    public function updateEducationProfile(int $id, array $attributes): array
    {
        $educationProfile = $this->update($attributes, $id);
        return [
            'educationProfile' => $educationProfile,
        ];

    }

}
