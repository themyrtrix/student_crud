<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_index_displays_data(): void
    {
        Student::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'age' => 20,
        ]);

        $response = $this->get(route('students.index'));

        $response->assertOk();
        $response->assertSeeText('John Doe');
    }

    public function test_store_creates_student_with_valid_data(): void
    {
        $response = $this->post(route('students.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'age' => 22,
        ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success', 'Student created successfully!');

        $this->assertDatabaseHas('students', [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'age' => 22,
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->from(route('students.index'))->post(route('students.store'), [
            'first_name' => '',
            'last_name' => '',
            'age' => '',
        ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHasErrors(['first_name', 'last_name', 'age']);
    }
}
