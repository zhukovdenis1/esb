<?php

namespace App\Modules\Admin\Announce\Http\Resources\Announce;

use App\Resources\BaseAdminListResource;
use Illuminate\Http\Request;

class AnnounceListResource extends BaseAdminListResource
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string|null
     */
    public static $wrap = 'announce';

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        $author = $this->author->user;
        $type = $this->type;

        return array_merge(parent::toArray($request),[
            'title' => $this->title,
            'author_name' => trim($author->last_name . ' ' . $author->first_name. ' ' . $author->middle_name),
            'type' => $type->name,
            'is_visible' => $this->is_visible ?'Видно' : 'Скрыто',
        ]);
    }
}
