<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\PracticeType;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class PracticeTypeListResource extends BaseAdminListResource
{
    public static $wrap = 'practice_type';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name
        ]);
    }
}
