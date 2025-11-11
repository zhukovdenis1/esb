<?php

namespace App\Modules\Admin\Group\Http\Requests\EducationProfile;

use App\Requests\BaseSortRequest;

class SortEducationProfileRequest extends BaseSortRequest
{
    /**
     * The sortable fields.
     *
     * @var array
     */
    protected array $sortableFields = [
        'id',
        'name',
        'is_active',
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
            'is_active' => 'nullable|boolean',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
    }
}
