<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'color' => ['nullable', Rule::in(array_keys(config('todo.accents')))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название проекта — обязательное поле.',
            'color.in' => 'Такого цвета нет.',
        ];
    }
}
