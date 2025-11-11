<?php

namespace App\Modules\Admin\Group\Http\Resources\Specialty;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class SpecialtyListResource extends BaseAdminListResource
{
    public static $wrap = 'specialty';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'level' => $this->level
        ]);
    }
}
