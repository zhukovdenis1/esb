<?php

namespace App\Modules\Admin\Group\Http\Resources\EducationProfile;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class EducationProfileListResource extends BaseAdminListResource
{
    public static $wrap = 'educationProfile';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'is_active' => $this->is_active ?'Да' : 'Нет',
        ]);
    }
}
