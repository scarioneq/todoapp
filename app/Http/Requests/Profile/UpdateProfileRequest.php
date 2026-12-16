<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажи имя.',
            'email.required' => 'Укажи email.',
            'email.email' => 'Email выглядит странно.',
            'email.unique' => 'Такой email уже занят.',
            'avatar.image' => 'Аватаром может быть только картинка.',
            'avatar.max' => 'Аватар не больше 2 МБ.',
        ];
    }
}
