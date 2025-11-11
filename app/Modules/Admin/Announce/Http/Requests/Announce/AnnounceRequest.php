<?php

namespace App\Modules\Admin\Announce\Http\Requests\Announce;

use App\Requests\BaseFormRequest;

class AnnounceRequest extends BaseFormRequest
{
    public function rules(): array
    {
        $rules = [
            'group_ids' => 'array|nullable',
            'group_ids.*' => 'integer|exists:groups,id',
            'title' => 'required|string|max:255',
            'text' => 'required|string',
            'announce_type_id' => 'required|exists:announce_types,id',
            'is_visible' => 'nullable|bool',
        ];

        if ($this->isMethod('POST')) {
            $rules['author_profile_id'] = 'required|integer|exists:profiles,id';
        }

        return $rules;
    }
}
