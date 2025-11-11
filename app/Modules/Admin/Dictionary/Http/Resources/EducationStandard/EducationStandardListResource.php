<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\EducationStandard;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class EducationStandardListResource extends BaseAdminListResource
{
    public static $wrap = 'education_standard';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
        ]);
    }
}
