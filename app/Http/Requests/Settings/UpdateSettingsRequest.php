<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => ['required', 'in:light,dark'],
            'accent_color' => ['required', Rule::in(array_keys(config('todo.accents')))],
            'notifications_enabled' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'theme.in' => 'Такой темы нет.',
            'accent_color.in' => 'Такого акцентного цвета нет.',
        ];
    }
}
