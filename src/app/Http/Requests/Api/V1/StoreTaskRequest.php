<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(TaskStatus::values())],
            'due_date' => 'nullable|date|after_or_equal:today',
            'assignee_id' => 'nullable|exists:users,id',
            'attachment' => 'nullable|file|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Пожалуйста, укажите название задачи',
            'status.in' => 'Допустимые статусы: ' . implode(', ', TaskStatus::values()),
            'due_date.after_or_equal' => 'Дата выполнения не может быть в прошлом',
            'assignee_id.exists' => 'Указанный исполнитель не найден',
            'attachment.max' => 'Максимальный размер файла - 10 МБ',
        ];
    }
}
