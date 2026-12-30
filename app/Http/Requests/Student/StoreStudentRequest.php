<?php

declare(strict_types=1);

namespace App\Http\Requests\Student;

use App\Data\Student\StudentData;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'phone' => ['required', 'string', 'max:15'],
            'course' => ['required', 'string', 'max:255'],
        ];
    }

    public function toDto(): StudentData
    {
        /** @var array{name: string, email: string, phone: string, course: string} $validated */
        $validated = $this->validated();

        return StudentData::fromArray($validated);
    }
}
