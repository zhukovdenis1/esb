<?php

namespace App\Modules\Admin\Group\Http\Requests\Specialty;

use App\Requests\BaseFormRequest as FormRequest;

class SpecialtyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'level' => 'nullable|string|max:255',
        ];
    }
}
