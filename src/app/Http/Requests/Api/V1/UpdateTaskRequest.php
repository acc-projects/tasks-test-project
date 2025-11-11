<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['sometimes', 'required', Rule::in(TaskStatus::values())],
            'due_date' => 'nullable|date|after_or_equal:today',
            'assignee_id' => 'nullable|exists:users,id',
            'attachment' => 'nullable|file|max:10240',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Укажите название задачи.',
            'status.in' => 'Допустимые статусы: ' . implode(', ', TaskStatus::values()),
            'due_date.after_or_equal' => 'Дата выполнения не может быть в прошлом.',
            'assignee_id.exists' => 'Указанный исполнитель не существует.',
            'attachment.max' => 'Максимальный размер вложения: 10 МБ.',
        ];
    }
}
