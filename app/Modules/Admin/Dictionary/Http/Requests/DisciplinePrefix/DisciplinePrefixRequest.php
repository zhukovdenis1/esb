<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\DisciplinePrefix;

use App\Requests\BaseFormRequest;

class DisciplinePrefixRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:5'
        ];
    }
}
