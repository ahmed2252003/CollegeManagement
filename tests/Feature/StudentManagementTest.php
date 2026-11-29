<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    // Authenticate as an administrator.
    private function signInAdmin(): void
    {
        $admin = User::factory()->create();

        $admin->forceFill([
            'is_admin' => true,
        ])->save();

        $this->actingAs($admin);
    }

    // Create a test department.
    private function makeDepartment(): Department
    {
        return Department::create([
            'name' => 'Computer Science',
            'code' => 'CS',
            'description' => 'Computer Science Department',
        ]);
    }

    // Prepare valid student information.
    private function studentData(
        Department $department,
        array $overrides = []
    ): array {
        return array_merge([
            'department_id' => $department->id,
            'student_number' => 'STU-TEST-001',
            'first_name' => 'Alex',
            'last_name' => 'Morgan',
            'email' => 'alex.test@example.com',
            'phone' => '0590000001',
            'date_of_birth' => '2000-01-15',
            'address' => 'Nablus',
            'status' => 'active',
        ], $overrides);
    }

    // Insert a student directly into the test database.
    private function makeStudent(
        Department $department,
        array $overrides = []
    ): Student {
        return Student::create(
            $this->studentData($department, $overrides)
        );
    }

    // 1. Test student listing.
    public function test_admin_can_view_student_list(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Alex')
            ->assertSee('Morgan');
    }

    // 2. Test student creation form.
    public function test_admin_can_open_student_creation_form(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->get(route('students.create'))
            ->assertOk()
            ->assertSee($department->name);
    }

    // 3. Test creating a student.
    public function test_admin_can_create_student(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $data = $this->studentData($department);

        $response = $this->post(
            route('students.store'),
            $data
        );

        $student = Student::where(
            'student_number',
            'STU-TEST-001'
        )->firstOrFail();

        $response->assertRedirect(
            route('students.show', $student)
        );

        $this->assertDatabaseHas('students', [
            'student_number' => 'STU-TEST-001',
            'email' => 'alex.test@example.com',
        ]);
    }

    // 4. Test displaying a student profile.
    public function test_admin_can_view_student_profile(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $student = $this->makeStudent($department);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Alex')
            ->assertSee('Morgan');
    }

    // 5. Test updating a student.
    public function test_admin_can_update_student(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $student = $this->makeStudent($department);

        $updatedData = $this->studentData(
            $department,
            [
                'first_name' => 'Alexandra',
                'phone' => '0591234567',
            ]
        );

        $this->put(
            route('students.update', $student),
            $updatedData
        )->assertRedirect(
            route('students.show', $student)
        );

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'first_name' => 'Alexandra',
            'phone' => '0591234567',
        ]);
    }

    // 6. Test duplicate student number prevention.
    public function test_duplicate_student_number_is_rejected(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department);

        $duplicateData = $this->studentData(
            $department,
            [
                'student_number' => 'STU-TEST-001',
                'email' => 'another.student@example.com',
            ]
        );

        $this->post(
            route('students.store'),
            $duplicateData
        )->assertSessionHasErrors('student_number');

        $this->assertDatabaseCount('students', 1);
    }

    // 7. Test duplicate email prevention.
    public function test_duplicate_student_email_is_rejected(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department);

        $duplicateData = $this->studentData(
            $department,
            [
                'student_number' => 'STU-TEST-002',
                'email' => 'alex.test@example.com',
            ]
        );

        $this->post(
            route('students.store'),
            $duplicateData
        )->assertSessionHasErrors('email');

        $this->assertDatabaseCount('students', 1);
    }

    // 8. Test searching and filtering students.
    public function test_admin_can_search_and_filter_students(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department, [
            'student_number' => 'STU-001',
            'email' => 'alex1@example.com',
            'status' => 'active',
        ]);

        $this->makeStudent($department, [
            'student_number' => 'STU-002',
            'email' => 'alex2@example.com',
            'status' => 'inactive',
        ]);

        $this->makeStudent($department, [
            'student_number' => 'STU-003',
            'first_name' => 'Sarah',
            'email' => 'sarah@example.com',
            'status' => 'active',
        ]);

        $this->get(route('students.index', [
            'search' => 'Alex',
            'status' => 'active',
        ]))
            ->assertOk()
            ->assertViewHas('students', function ($students) {
                return $students->total() === 1;
            })
            ->assertSee('alex1@example.com')
            ->assertDontSee('alex2@example.com');
    }

    // 9. Students with enrollments cannot be deleted.
    public function test_student_with_enrollments_cannot_be_deleted(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $student = $this->makeStudent($department);

        $course = Course::create([
            'department_id' => $department->id,
            'course_code' => 'CS101',
            'course_name' => 'Introduction to Programming',
            'description' => 'Programming fundamentals',
            'credits' => 3,
        ]);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ]);

        $this->delete(
            route('students.destroy', $student)
        )
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
        ]);
    }

    // 10. Students without enrollments can be deleted.
    public function test_admin_can_delete_student_without_enrollments(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $student = $this->makeStudent($department);

        $this->delete(
            route('students.destroy', $student)
        )
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    public function test_admin_can_update_linked_student_email_and_portal_account(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);

        $user = User::factory()->create([
            'email' => $student->email,
        ]);

        $user->forceFill([
            'student_id' => $student->id,
        ])->save();

        $updatedData = $this->studentData($department, [
            'first_name' => 'Alexandra',
            'email' => 'alexandra@example.com',
        ]);

        $this->put(route('students.update', $student), $updatedData)
            ->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'alexandra@example.com',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'alexandra@example.com',
            'name' => 'Alexandra Morgan',
        ]);
    }

    public function test_admin_cannot_change_student_email_to_an_existing_user_email(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);

        $linkedUser = User::factory()->create([
            'email' => $student->email,
        ]);

        $linkedUser->forceFill([
            'student_id' => $student->id,
        ])->save();

        User::factory()->create([
            'email' => 'already-used@example.com',
        ]);

        $updatedData = $this->studentData($department, [
            'email' => 'already-used@example.com',
        ]);

        $this->put(route('students.update', $student), $updatedData)
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => $student->email,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $linkedUser->id,
            'email' => $student->email,
        ]);
    }

    public function test_deleting_student_also_deletes_linked_portal_account(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);

        $user = User::factory()->create([
            'email' => $student->email,
        ]);

        $user->forceFill([
            'student_id' => $student->id,
        ])->save();

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}
