<?php

namespace App\Modules\Admin\SimpleExampleTemplate\Http\Resources\SimpleExample;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class SimpleExampleListResource extends BaseAdminListResource
{
    public static $wrap = 'simple_example';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'id' => $this->id
        ]);
    }
}
