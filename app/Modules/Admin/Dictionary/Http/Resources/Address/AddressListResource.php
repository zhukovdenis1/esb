<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\Address;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class AddressListResource extends BaseAdminListResource
{
    public static $wrap = 'address';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'address' => $this->address
        ]);
    }
}
