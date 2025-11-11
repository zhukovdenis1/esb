<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\Cabinet;


use App\Requests\BaseSortRequest;

class SortCabinetRequest extends BaseSortRequest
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
            'address_id' => 'nullable|integer',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
    }
}
