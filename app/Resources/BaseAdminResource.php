<?php

namespace App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseAdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
//        $data = (is_array($this->resource))
//            ? $this->resource
//            : $this->resource->toArray();
//
//        return $data;


        return array_merge(parent::toArray($request), [
            'created_at' => $this->created_at?->format('d.m.Y, H:i:s'),
            'updated_at' => $this->updated_at?->format('d.m.Y, H:i:s'),
        ]);

    }
}
