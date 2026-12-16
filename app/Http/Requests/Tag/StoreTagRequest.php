<?php

namespace App\Http\Requests\Tag;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags', 'name')->where('user_id', $this->user()->id),
            ],
            'color' => ['nullable', Rule::in(array_keys(config('todo.accents')))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название метки — обязательное поле.',
            'name.unique' => 'Такая метка уже есть.',
            'color.in' => 'Такого цвета нет.',
        ];
    }
}
