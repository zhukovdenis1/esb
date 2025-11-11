<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\EducationStandard;


use App\Requests\BaseSortRequest;

class SortEducationStandardRequest extends BaseSortRequest
{
    protected array $sortableFields = [
        'id',
        'name',
        'updated_at',
        'created_at',
    ];

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'id' => 'nullable|integer',
            'name' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
            'q'     => 'nullable|string|max:100',
            'page'  => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:50'
        ]);
    }
}
