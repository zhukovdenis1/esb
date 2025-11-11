<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\Cabinet;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class CabinetListResource extends BaseAdminListResource
{
    public static $wrap = 'cabinet';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
        ]);
    }
}
