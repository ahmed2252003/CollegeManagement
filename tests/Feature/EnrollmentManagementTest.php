<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentManagementTest extends TestCase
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
    private function makeDepartment(): Department
    {
        return Department::create([
            'name' => 'Computer Science',
            'code' => 'CS',
            'description' => 'Computer Science Department',
        ]);
    }

    // Create a test student.
    private function makeStudent(Department $department): Student
    {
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
    private function makeCourse(Department $department): Course
    {
        return Course::create([
            'department_id' => $department->id,
            'course_code' => 'CS101',
            'course_name' => 'Introduction to Programming',
            'description' => 'Programming fundamentals',
            'credits' => 3,
        ]);
    }

    // Create a test enrollment.
    private function makeEnrollment(
        Student $student,
        Course $course,
        array $overrides = []
    ): Enrollment {
        return Enrollment::create(array_merge([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ], $overrides));
    }


    // 1. Admin can view enrollment list.
    public function test_admin_can_view_enrollment_list(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $this->makeEnrollment($student, $course);

        $this->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee('Alex')
            ->assertSee('Introduction to Programming')
            ->assertViewHas('stats', function ($stats) {
                return $stats['total'] === 1
                    && $stats['enrolled'] === 1
                    && $stats['completed'] === 0
                    && $stats['dropped'] === 0;
            });
    }


    // 2. Admin can search enrollments by student name.
    public function test_admin_can_search_enrollments_by_student_name(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $enrollment = $this->makeEnrollment($student, $course);

        $this->get(route('enrollments.index', [
            'search' => 'Alex Morgan',
        ]))
            ->assertOk()
            ->assertViewHas('enrollments', function ($enrollments) use ($enrollment) {
                return $enrollments->total() === 1
                    && $enrollments->items()[0]->id === $enrollment->id;
            });
    }


    // 3. Admin can filter enrollments.
    public function test_admin_can_filter_enrollments(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $expected = $this->makeEnrollment($student, $course);

        $this->makeEnrollment($student, $course, [
            'semester' => 'Spring',
            'status' => 'completed',
        ]);

        $this->makeEnrollment($student, $course, [
            'academic_year' => '2027-2028',
            'status' => 'dropped',
        ]);

        $this->get(route('enrollments.index', [
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
        ]))
            ->assertOk()
            ->assertViewHas('enrollments', function ($enrollments) use ($expected) {
                return $enrollments->total() === 1
                    && $enrollments->items()[0]->id === $expected->id;
            });
    }


    // 4. Admin can open enrollment creation form.
    public function test_admin_can_open_enrollment_creation_form(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $this->get(route('enrollments.create'))
            ->assertOk()
            ->assertViewHas('students', function ($students) use ($student) {
                return $students->contains('id', $student->id);
            })
            ->assertViewHas('courses', function ($courses) use ($course) {
                return $courses->contains('id', $course->id);
            });
    }


    // 5. Admin can create an enrollment.
    public function test_admin_can_create_enrollment(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $this->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ])
            ->assertRedirect(route('enrollments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
        ]);
    }


    // 6. Admin can view enrollment details.
    public function test_admin_can_view_enrollment_details(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $enrollment = $this->makeEnrollment($student, $course);

        $this->get(route('enrollments.show', $enrollment))
            ->assertOk()
            ->assertViewHas('enrollment', function ($loadedEnrollment) use ($student, $course) {
                return $loadedEnrollment->student->is($student)
                    && $loadedEnrollment->course->is($course)
                    && $loadedEnrollment->student->department->is($student->department)
                    && $loadedEnrollment->course->department->is($course->department);
            });
    }


    // 7. Admin can open enrollment editing form.
    public function test_admin_can_open_enrollment_edit_form(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $enrollment = $this->makeEnrollment($student, $course);

        $this->get(route('enrollments.edit', $enrollment))
            ->assertOk()
            ->assertViewHas('enrollment', function ($loadedEnrollment) use ($enrollment) {
                return $loadedEnrollment->is($enrollment);
            });
    }


    // 8. Admin can update enrollment information and status.
    public function test_admin_can_update_enrollment(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $enrollment = $this->makeEnrollment($student, $course);

        $this->put(route('enrollments.update', $enrollment), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Spring',
            'academic_year' => '2026-2027',
            'status' => 'completed',
            'enrolled_at' => '2026-09-01',
        ])
            ->assertRedirect(route('enrollments.show', $enrollment))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'semester' => 'Spring',
            'status' => 'completed',
        ]);
    }


    // 9. Duplicate enrollments are rejected.
    public function test_duplicate_enrollment_is_rejected(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $this->makeEnrollment($student, $course);

        $this->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ])
            ->assertSessionHasErrors('academic_year');

        $this->assertDatabaseCount('enrollments', 1);
    }


    // 10. An enrollment can retain its existing unique combination.
    public function test_enrollment_can_be_updated_without_changing_unique_combination(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $enrollment = $this->makeEnrollment($student, $course);

        $this->put(route('enrollments.update', $enrollment), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'completed',
            'enrolled_at' => '2026-09-01',
        ])
            ->assertRedirect(route('enrollments.show', $enrollment))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseCount('enrollments', 1);
    }


    // 11. Invalid status and academic year are rejected.
    public function test_invalid_enrollment_data_is_rejected(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $this->post(route('enrollments.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => 'invalid-year',
            'status' => 'unknown',
            'enrolled_at' => '2026-09-01',
        ])
            ->assertSessionHasErrors([
                'academic_year',
                'status',
            ]);

        $this->assertDatabaseCount('enrollments', 0);
    }


    // 12. Admin can delete an enrollment.
    public function test_admin_can_delete_enrollment(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();
        $student = $this->makeStudent($department);
        $course = $this->makeCourse($department);

        $enrollment = $this->makeEnrollment($student, $course);

        $this->delete(route('enrollments.destroy', $enrollment))
            ->assertRedirect(route('enrollments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('enrollments', [
            'id' => $enrollment->id,
        ]);
    }
}
