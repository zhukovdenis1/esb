<?php

namespace App\Modules\Admin\Dictionary\Http\Requests\AnnounceType;

use App\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class AnnounceTypeRequest extends BaseFormRequest
{
    public function rules(): array
    {
        if ($this->isMethod('POST')) {
            return [
                'name' => 'required|string|max:255|unique:announce_types,name',
            ];
        } else {
            return [
                'name' => ['required', 'string', 'max:255',
                    Rule::unique('announce_types', 'name')->ignore($this->announce_type->id)],
            ];
        }
    }
}
