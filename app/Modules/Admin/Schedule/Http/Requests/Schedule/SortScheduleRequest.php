<?php

namespace App\Modules\Admin\Schedule\Http\Requests\Schedule;


use App\Requests\BaseSortRequest;
use Illuminate\Validation\Rule;

class SortScheduleRequest extends BaseSortRequest
{
    protected array $sortableFields = [
        'id',
        'title',
        'discipline_name',
        'teacher_name',
        'type',
        'is_cancel',
        'updated_at',
        'created_at',
    ];

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'id' => 'nullable|integer',
            'title' => 'nullable|string|max:255',
            'type' => [
                'nullable', 'string',
                Rule::in(array_keys(config('enum.schedule_type')))
            ],
            'is_cancel' => 'nullable|boolean',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
    }
}
