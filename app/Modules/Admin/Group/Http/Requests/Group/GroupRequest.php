<?php

namespace App\Modules\Admin\Group\Http\Requests\Group;

use App\Requests\BaseFormRequest as FormRequest;
use Illuminate\Validation\Rule;

class GroupRequest extends FormRequest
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
            'semester' => [
                'nullable', 'integer',
                Rule::in(array_keys(config('enum.semester')))
            ],
            'profile_id' => 'nullable|integer',
            'note' => 'nullable|string|max:255',
            'curriculum_upload_type' => 'nullable|string|in:file,url',
            'curriculum_file' => $this->isCreating() ? 'nullable|required_if:curriculum_upload_type,file|file|mimes:pdf,doc,docx,xls,xlsx|max:10240' : 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'curriculum_url' => 'nullable|string|required_if:curriculum_upload_type,url',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
            'details' => 'nullable|array',
            'details.specialty_id' => 'nullable|integer',
            'details.edu_form' => [
                'nullable', 'string',
                Rule::in(array_keys(config('enum.edu_form')))
            ],
            'details.level' => [
                'nullable', 'string',
                Rule::in(array_keys(config('enum.edu_level')))
            ],
            'details.faculty_id' => 'nullable|integer',
            'details.education_profile_id' => 'nullable|integer',
            'details.decree_num' => 'nullable|string|max:255',
            'details.decree_date' => 'nullable|date',
            'semesters' => 'nullable|array',
            'semesters.*.id' => 'nullable|integer|exists:semesters,id',
            'semesters.*.number' => 'required|integer|min:1|max:20|distinct',
            'semesters.*.start_date' => 'nullable|date',
            'semesters.*.end_date' => 'nullable|date|after:semesters.*.start_date',
            'subgroups' => 'nullable|array',
            'subgroups.*.id' => 'nullable|integer',
            'subgroups.*.name' => 'required|string|max:255',
            'subgroups.*.profile_ids' => 'nullable|array',
            'subgroups.*.profile_ids.*' => 'nullable|integer',
        ];
    }

    /**
     */
    private function isCreating(): bool
    {
        return $this->route()->getActionMethod() === 'store';
    }
}
