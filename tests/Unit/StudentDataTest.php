<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Data\Student\StudentData;
use PHPUnit\Framework\TestCase;

class StudentDataTest extends TestCase
{
    public function test_from_array_and_to_array_preserve_student_attributes(): void
    {
        $input = [
            'name' => 'Fathima Rizna',
            'email' => 'fathima@example.com',
            'phone' => '0771234501',
            'course' => 'Information Technology',
        ];

        $dto = StudentData::fromArray($input);

        $this->assertSame($input['name'], $dto->name);
        $this->assertSame($input['email'], $dto->email);
        $this->assertSame($input['phone'], $dto->phone);
        $this->assertSame($input['course'], $dto->course);
        $this->assertSame($input, $dto->toArray());
    }
}
