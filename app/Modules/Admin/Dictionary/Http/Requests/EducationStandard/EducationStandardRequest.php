<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\EducationStandard;

use App\Requests\BaseFormRequest;

class EducationStandardRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:10'
        ];
    }
}
