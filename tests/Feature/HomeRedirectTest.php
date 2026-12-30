<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class HomeRedirectTest extends TestCase
{
    public function test_home_redirects_to_students_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('students.index'));
    }
}
