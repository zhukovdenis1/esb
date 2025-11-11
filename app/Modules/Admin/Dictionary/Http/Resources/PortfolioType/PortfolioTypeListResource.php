<?php

namespace App\Modules\Admin\Dictionary\Http\Resources\PortfolioType;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class PortfolioTypeListResource extends BaseAdminListResource
{
    public static $wrap = 'portfolio_type';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'is_active' => $this->is_active ? 'Да' : 'Нет'
        ]);
    }
}
