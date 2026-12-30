<?php

declare(strict_types=1);

namespace App\Http\Requests\Student;

use App\Data\Student\StudentData;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, Unique|string>>
     */
    public function rules(): array
    {
        /** @var Student|null $student */
        $student = $this->route('student');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student),
            ],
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
