<?php

namespace App\Modules\Admin\Group\Http\Requests\Group;

use App\Requests\BaseSortRequest;
use Illuminate\Validation\Rule;

class SortGroupRequest extends BaseSortRequest
{
    /**
     * The sortable fields.
     *
     * @var array
     */
    protected array $sortableFields = [
        'id',
        'name',
        'semester',
        'edu_form',
        'level',
        'updated_at',
        'created_at',
    ];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'id' => 'nullable|integer',
            'name' => 'nullable|string|max:255',
            'semester' => ['nullable', 'integer', Rule::in(array_keys(config('enum.semester')))],
            'profile_id' => 'nullable|integer',
            'specialty_id' => 'nullable|integer',
            'edu_form' => ['nullable', 'string', Rule::in(array_keys(config('enum.edu_form')))],
            'level' => ['nullable', 'string', Rule::in(array_keys(config('enum.edu_level')))],
            'faculty_id' => 'nullable|integer',
            'education_profile_id' => 'nullable|integer',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
            'q'    => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1',
            'limit'=> 'nullable|integer|min:1|max:50'
        ]);
    }
}
