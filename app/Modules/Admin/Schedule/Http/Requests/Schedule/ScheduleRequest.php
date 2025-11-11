<?php

namespace App\Modules\Admin\Schedule\Http\Requests\Schedule;

use App\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'date_time' => 'required|date_format:Y-m-d H:i',
            'discipline_id' => 'required|integer',
            'profile_id' => 'nullable|integer',
            'group_ids' => 'nullable|array|exists:groups,id',
            'duration' => ['required', 'regex:/^\d{1,2}:[0-9]{2}$/'],
            'note' => 'nullable|string|max:255',
            'is_cancel' => 'nullable|bool',
            'type' => [
                'required', 'string',
                Rule::in(array_keys(config('enum.schedule_type')))
            ],
            'remote_details.url' => 'nullable|string|max:255',
            'remote_details.record_url' => 'nullable|string|max:255',
            'unremote_details.cabinet_id' => 'nullable|integer',
        ];
    }

}
