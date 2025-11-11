<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\Cabinet;

use App\Requests\BaseFormRequest;

class CabinetRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address_id' => 'required|integer',
        ];
    }
}
