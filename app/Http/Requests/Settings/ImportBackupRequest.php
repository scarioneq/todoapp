<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class ImportBackupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'backup' => ['required', 'file', 'mimes:json', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'backup.required' => 'Выбери файл резервной копии.',
            'backup.file' => 'Это не файл.',
            'backup.mimes' => 'Файл должен быть в формате JSON.',
            'backup.max' => 'Файл слишком большой (не больше 10 МБ).',
        ];
    }
}
