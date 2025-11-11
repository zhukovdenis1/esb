<?php

namespace App\Modules\Admin\Schedule\Http\Resources\Schedule;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class ScheduleListResource extends BaseAdminListResource
{
    public static $wrap = 'schedule';

    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'title' => $this->title,
            'type' => $this->type ? config('enum.schedule_type')[$this->type]: null,
            'discipline_name' => $this->discipline_name,
            'teacher_name' => $this->teacher_name,
            'is_cancel' => $this->is_cancel ?'Да' : 'Нет',
        ]);
    }
}
