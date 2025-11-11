<?php

namespace App\Modules\Admin\Group\Http\Resources\Faculty;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class FacultyListResource extends BaseAdminListResource
{
    public static $wrap = 'faculty';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'decan' => $this->decan
        ]);
    }
}
