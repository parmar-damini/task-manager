<?php

namespace App\Http\Requests\Task;

use Carbon\Carbon;
use Illuminate\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|min:3',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (
                $this->priority === 'high' &&
                $this->due_date &&
                Carbon::parse($this->due_date)->gt(now()->addDays(7))
            ) {
                $validator->errors()->add(
                    'due_date',
                    'High priority tasks must be within 7 days.'
                );
            }
        });
    }
}
