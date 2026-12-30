<?php

declare(strict_types=1);

namespace App\Data\Student;

final readonly class StudentData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public string $course,
    ) {}

    /**
     * Create a StudentData instance from validated request data.
     *
     * @param  array{name: string, email: string, phone: string, course: string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            phone: $data['phone'],
            course: $data['course'],
        );
    }

    /**
     * Convert the DTO to an attribute array suitable for Eloquent mass assignment.
     *
     * @return array{name: string, email: string, phone: string, course: string}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'course' => $this->course,
        ];
    }
}
