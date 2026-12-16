<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажи имя.',
            'email.required' => 'Укажи email.',
            'email.email' => 'Email выглядит странно.',
            'email.unique' => 'Такой email уже зарегистрирован.',
            'password.required' => 'Придумай пароль.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.min' => 'Пароль не короче 8 символов.',
        ];
    }
}
