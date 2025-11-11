<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\AnnounceType;


use App\Requests\BaseSortRequest;

class SortAnnounceTypeRequest extends BaseSortRequest
{
    protected array $sortableFields = [
        'id',
        'name',
        'createdAt',
    ];

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'id' => 'nullable|integer',
            'name' => 'nullable|string',
        ]);
    }
}
