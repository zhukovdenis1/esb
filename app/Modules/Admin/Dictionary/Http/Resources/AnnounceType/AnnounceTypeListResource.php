<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\AnnounceType;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class AnnounceTypeListResource extends BaseAdminListResource
{
    public static $wrap = 'announce_type';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request),[
            'name' => $this->name,
        ]);
    }
}
