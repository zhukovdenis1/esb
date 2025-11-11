<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\DisciplinePrefix;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class DisciplinePrefixListResource extends BaseAdminListResource
{
    public static $wrap = 'discipline_prefix';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name
        ]);
    }
}
