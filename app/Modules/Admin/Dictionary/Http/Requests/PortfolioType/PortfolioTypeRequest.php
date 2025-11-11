<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\PortfolioType;

use App\Requests\BaseFormRequest;

class PortfolioTypeRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean'
        ];
    }
}
