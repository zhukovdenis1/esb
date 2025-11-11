<?php

namespace App\Modules\Admin\SimpleExampleTemplate\Http\Requests\SimpleExample;

use App\Requests\BaseFormRequest;

class SimpleExampleRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
        ];
    }
}
