<?php

namespace App\Modules\Admin\Group\Http\Requests\EducationProfile;

use App\Requests\BaseFormRequest as FormRequest;

class EducationProfileRequest extends FormRequest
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
            'is_active' => 'nullable|boolean',
        ];
    }
}
