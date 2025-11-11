<?php

namespace App\Modules\Admin\Group\Http\Requests\Faculty;

use App\Requests\BaseFormRequest as FormRequest;

class FacultyRequest extends FormRequest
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
            'decan' => 'nullable|string|max:255',
        ];
    }
}
