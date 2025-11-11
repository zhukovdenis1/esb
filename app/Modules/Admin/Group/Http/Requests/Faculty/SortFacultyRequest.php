<?php

namespace App\Modules\Admin\Group\Http\Requests\Faculty;

use App\Requests\BaseSortRequest;

class SortFacultyRequest extends BaseSortRequest
{
    /**
     * The sortable fields.
     *
     * @var array
     */
    protected array $sortableFields = [
        'id',
        'name',
        'decan',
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
            'decan' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
    }
}
