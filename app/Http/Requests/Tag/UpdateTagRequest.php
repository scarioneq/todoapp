<?php

namespace App\Http\Requests\Tag;

use Illuminate\Validation\Rule;

class UpdateTagRequest extends StoreTagRequest
{

    public function rules(): array
    {
        $rules = parent::rules();

        $rules['name'] = [
            'required',
            'string',
            'max:255',
            Rule::unique('tags', 'name')
                ->where('user_id', $this->user()->id)
                ->ignore($this->route('tag')),
        ];

        return $rules;
    }
}
