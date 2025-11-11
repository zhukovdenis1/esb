<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\PracticeType;

use App\Requests\BaseFormRequest;

class PracticeTypeRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255'
        ];
    }
}
