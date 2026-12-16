<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'project_id' => ['nullable', 'integer', Rule::exists('projects', 'id')->where('user_id', $userId)],
            'section_id' => ['nullable', 'integer', Rule::exists('sections', 'id')],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'integer', 'between:1,4'],
            'recurrence' => ['nullable', 'in:daily,weekly,biweekly,monthly'],
            'recurrence_days' => ['nullable', 'array'],
            'recurrence_days.*' => ['integer', 'between:1,7'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', Rule::exists('tags', 'id')->where('user_id', $userId)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Название задачи — обязательное поле.',
            'priority.required' => 'Выбери приоритет.',
            'priority.between' => 'Приоритет должен быть от 1 до 4.',
            'recurrence.in' => 'Такого правила повторения нет.',
        ];
    }
}
