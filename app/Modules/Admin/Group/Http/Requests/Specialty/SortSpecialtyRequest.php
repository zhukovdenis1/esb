<?php

namespace App\Modules\Admin\Group\Http\Requests\Specialty;

use App\Requests\BaseSortRequest;

class SortSpecialtyRequest extends BaseSortRequest
{
    /**
     * The sortable fields.
     *
     * @var array
     */
    protected array $sortableFields = [
        'id',
        'name',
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
            'level' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
    }
}
