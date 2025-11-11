<?php

namespace App\Modules\Admin\Announce\Http\Requests\Announce;


use App\Requests\BaseSortRequest;

class SortAnnounceRequest extends BaseSortRequest
{
    /**
     * The sortable fields.
     *
     * @var array
     */
    protected array $sortableFields = [
        'id',
        'title',
        'authorName',
        'type',
        'isVisible',
        'createdAt',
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
            'title' => 'nullable|string',
            'author_name' => 'nullable|string',
            'type' => 'nullable|string',
            'is_visible' => 'nullable|boolean',
        ]);
    }
}
