<?php

namespace App\Modules\Admin\Group\Http\Resources\Group;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class GroupListResource extends BaseAdminListResource
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string|null
     */
    public static $wrap = 'group';

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'semester' => $this->semester ? config('enum.semester')[$this->semester]: null,
            'edu_form' => $this->edu_form ? config('enum.edu_form')[$this->edu_form]: null,
            'level' => $this->level ? config('enum.edu_level')[$this->level]: null,
        ]);
    }
}
