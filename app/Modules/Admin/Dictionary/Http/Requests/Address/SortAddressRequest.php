<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\Address;


use App\Requests\BaseSortRequest;

class SortAddressRequest extends BaseSortRequest
{
    protected array $sortableFields = [
        'id',
        'name',
        'address',
        'updated_at',
        'created_at',
    ];


    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'id' => 'nullable|integer',
            'name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
    }
}
