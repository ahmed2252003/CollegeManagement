<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    // Authenticate as administrator.
    private function signInAdmin(): void
    {
        $admin = User::factory()->create();

        $admin->forceFill([
            'is_admin' => true,
        ])->save();

        $this->actingAs($admin);
    }

    // Create a test department.
    private function makeDepartment(array $overrides = []): Department
    {
        return Department::create(array_merge([
            'name' => 'Computer Science',
            'code' => 'CS',
            'description' => 'Computer Science Department',
        ], $overrides));
    }

    // Create a test student.
    private function makeStudent(
        Department $department
    ): Student {
        return Student::create([
            'department_id' => $department->id,
            'student_number' => 'STU-TEST-001',
            'first_name' => 'Alex',
            'last_name' => 'Morgan',
            'email' => 'alex.test@example.com',
            'phone' => '0590000001',
            'status' => 'active',
        ]);
    }

    // Create a test course.
    private function makeCourse(
        Department $department
    ): Course {
        return Course::create([
            'department_id' => $department->id,
            'course_code' => 'CS101',
            'course_name' => 'Introduction to Programming',
            'description' => 'Programming fundamentals',
            'credits' => 3,
        ]);
    }


    // 1. Admin can view department list.
    public function test_admin_can_view_department_list(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->get(route('departments.index'))
            ->assertOk()
            ->assertSee('Computer Science')
            ->assertSee('CS');
    }


    // 2. Admin can search departments by name or code.

    public function test_admin_can_search_departments(): void
    {
        $this->signInAdmin();

        $this->makeDepartment();

        $itDepartment = $this->makeDepartment([
            'name' => 'Information Technology',
            'code' => 'IT',
            'description' => 'Information Technology Department',
        ]);

        $this->get(route('departments.index', [
            'search' => 'IT',
        ]))
            ->assertOk()
            ->assertSee('Information Technology')
            ->assertViewHas('departments', function ($departments) use ($itDepartment) {
                return $departments->total() === 1
                    && $departments->items()[0]->id === $itDepartment->id;
            });
    }


    // 3. Admin can open department creation form.
    public function test_admin_can_open_department_creation_form(): void
    {
        $this->signInAdmin();

        $this->get(route('departments.create'))
            ->assertOk();
    }


    // 4. Admin can create a department.
    public function test_admin_can_create_department(): void
    {
        $this->signInAdmin();

        $this->post(route('departments.store'), [
            'name' => 'Information Technology',
            'code' => 'IT',
            'description' => 'IT Department',
        ])
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'name' => 'Information Technology',
            'code' => 'IT',
        ]);
    }


    // 5. Admin can view department details and relationships.
    public function test_admin_can_view_department_details(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department);
        $this->makeCourse($department);

        $this->get(route('departments.show', $department))
            ->assertOk()
            ->assertViewHas('department', function ($loadedDepartment) {
                return $loadedDepartment->students_count === 1
                    && $loadedDepartment->courses_count === 1;
            });
    }


    // 6. Admin can open department editing form.
    public function test_admin_can_open_department_edit_form(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->get(route('departments.edit', $department))
            ->assertOk()
            ->assertSee('Computer Science');
    }


    // 7. Admin can update a department.
    public function test_admin_can_update_department(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->put(
            route('departments.update', $department),
            [
                'name' => 'Computer Science',
                'code' => 'CS',
                'description' => 'Updated department description',
            ]
        )
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Computer Science',
            'code' => 'CS',
            'description' => 'Updated department description',
        ]);
    }


    // 8. Duplicate department names are rejected.
    public function test_duplicate_department_name_is_rejected(): void
    {
        $this->signInAdmin();

        $this->makeDepartment();

        $this->post(route('departments.store'), [
            'name' => 'Computer Science',
            'code' => 'NEW',
            'description' => 'Another department',
        ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('departments', 1);
    }


    // 9. Duplicate department codes are rejected.
    public function test_duplicate_department_code_is_rejected(): void
    {
        $this->signInAdmin();

        $this->makeDepartment();

        $this->post(route('departments.store'), [
            'name' => 'Information Technology',
            'code' => 'CS',
            'description' => 'Another department',
        ])
            ->assertSessionHasErrors('code');

        $this->assertDatabaseCount('departments', 1);
    }


    // 10. Department with assigned students cannot be deleted.
    public function test_department_with_students_cannot_be_deleted(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department);

        $this->delete(
            route('departments.destroy', $department)
        )
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
        ]);
    }


    // 11. Department with assigned courses cannot be deleted.
    public function test_department_with_courses_cannot_be_deleted(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeCourse($department);

        $this->delete(
            route('departments.destroy', $department)
        )
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
        ]);
    }


    // 12. Empty department can be deleted.
    public function test_admin_can_delete_empty_department(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->delete(
            route('departments.destroy', $department)
        )
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('departments', [
            'id' => $department->id,
        ]);
    }
}
