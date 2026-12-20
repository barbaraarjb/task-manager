<?php

namespace App\Concerns;

use App\Enums\TaskPriority;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait TaskValidationRules
{
    /**
     * @return array<string, array<int, ValidationRule|array<mixed>|string|\Stringable>>
     */
    protected function taskRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
            'categories' => ['array'],
            'categories.*' => [
                'integer',
                'distinct',
                Rule::exists(Category::class, 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }
}
