<?php

namespace App\Requests;

class BaseSearchRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'q'     => 'nullable|string|max:255',
            'page'  => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:50'
        ];
    }
}
