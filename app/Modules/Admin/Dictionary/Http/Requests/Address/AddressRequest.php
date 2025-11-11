<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\Address;

use App\Requests\BaseFormRequest;

class AddressRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ];
    }
}
