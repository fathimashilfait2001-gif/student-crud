<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\Student\StudentData;
use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentService
{
    /**
     * Retrieve a paginated list of students, optionally filtered by a search term.
     *
     * @return LengthAwarePaginator<int, Student>
     */
    public function paginate(?string $search = null, int $perPage = 5): LengthAwarePaginator
    {
        $term = $search !== null ? trim($search) : null;

        return Student::query()
            ->when($term, fn ($query) => $query->search($term))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(StudentData $data): Student
    {
        return Student::query()->create($data->toArray());
    }

    public function update(Student $student, StudentData $data): Student
    {
        $student->update($data->toArray());

        return $student->refresh();
    }

    public function delete(Student $student): void
    {
        $student->delete();
    }
}
