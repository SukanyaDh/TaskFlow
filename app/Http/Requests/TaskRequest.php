<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'project_id'       => ['required', 'exists:projects,id'],
            'parent_id'        => ['nullable', 'exists:tasks,id'],
            'assigned_to'      => ['nullable', 'exists:users,id'],
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:5000'],
            'status'           => ['required', Rule::in(Task::STATUSES)],
            'priority'         => ['required', Rule::in(Task::PRIORITIES)],
            'due_date'         => ['nullable', 'date'],
            'estimated_hours'  => ['nullable', 'numeric', 'min:0', 'max:999'],
            'tags'             => ['nullable', 'array'],
            'tags.*'           => ['exists:tags,id'],
        ];
    }
}
