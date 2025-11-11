<?php

namespace App\Modules\Admin\Announce\Http\Resources\Announce;

use App\Resources\BaseAdminResource;
use Illuminate\Http\Request;

class AnnounceResource extends BaseAdminResource
{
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

        $authorName = trim($author->last_name . ' ' . $author->first_name. ' ' . $author->middle_name);

        unset($this->author);

        return array_merge(parent::toArray($request),[
            'title' => $this->title,
            'text' => $this->text,
            'author_name' => $authorName,
            'announce_type_id' => $type->id,
            'is_visible' => $this->is_visible,
        ]);
    }
}
