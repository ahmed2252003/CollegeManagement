<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseManagementTest extends TestCase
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
    private function makeDepartment(array $overrides = []): Department
    {
        return Department::create(array_merge([
            'name' => 'Computer Science',
            'code' => 'CS',
            'description' => 'Computer Science Department',
        ], $overrides));
    }

    // Create a test course.
    private function makeCourse(
        Department $department,
        array $overrides = []
    ): Course {
        return Course::create(array_merge([
            'department_id' => $department->id,
            'course_code' => 'CS101',
            'course_name' => 'Introduction to Programming',
            'description' => 'Programming fundamentals',
            'credits' => 3,
        ], $overrides));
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

    // 1. Admin can view course list.
    public function test_admin_can_view_course_list(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeCourse($department);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Introduction to Programming')
            ->assertSee('CS101');
    }

    // 2. Admin can search courses using department code.
    public function test_admin_can_search_courses_by_department_code(): void
    {
        $this->signInAdmin();

        $this->makeDepartment();

        $itDepartment = $this->makeDepartment([
            'name' => 'Information Technology',
            'code' => 'IT',
            'description' => 'IT Department',
        ]);

        $course = $this->makeCourse($itDepartment, [
            'course_code' => 'IT101',
            'course_name' => 'Network Fundamentals',
        ]);

        $this->get(route('courses.index', [
            'search' => 'IT',
        ]))
            ->assertOk()
            ->assertViewHas('courses', function ($courses) use ($course) {
                return $courses->total() === 1
                    && $courses->items()[0]->id === $course->id;
            });
    }

    // 3. Admin can filter courses by department.
    public function test_admin_can_filter_courses_by_department(): void
    {
        $this->signInAdmin();

        $cs = $this->makeDepartment();

        $it = $this->makeDepartment([
            'name' => 'Information Technology',
            'code' => 'IT',
        ]);

        $course1 = $this->makeCourse($cs);

        $this->makeCourse($it, [
            'course_code' => 'IT101',
            'course_name' => 'Networking',
        ]);

        $this->get(route('courses.index', [
            'department_id' => $cs->id,
        ]))
            ->assertOk()
            ->assertViewHas('courses', function ($courses) use ($course1) {
                return $courses->total() === 1
                    && $courses->items()[0]->id === $course1->id;
            });
    }

    // 4. Admin can open course creation form.
    public function test_admin_can_open_course_creation_form(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSee($department->name);
    }

    // 5. Admin can create a course.
    public function test_admin_can_create_course(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->post(route('courses.store'), [
            'department_id' => $department->id,
            'course_code' => 'CS102',
            'course_name' => 'Database Management',
            'description' => 'Database fundamentals',
            'credits' => 3,
        ])
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'course_code' => 'CS102',
            'course_name' => 'Database Management',
            'department_id' => $department->id,
        ]);
    }

    // 6. Admin can view course details.
    public function test_admin_can_view_course_details(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $course = $this->makeCourse($department);

        $student = $this->makeStudent($department);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertViewHas('course', function ($loadedCourse) use ($student) {
                return $loadedCourse->students_count === 1
                    && $loadedCourse->enrollments->count() === 1
                    && $loadedCourse->enrollments->first()
                        ->student->is($student);
            });
    }

    // 7. Admin can open course editing form.
    public function test_admin_can_open_course_edit_form(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $course = $this->makeCourse($department);

        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('Introduction to Programming');
    }

    // 8. Admin can update a course.
    public function test_admin_can_update_course(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $course = $this->makeCourse($department);

        $this->put(route('courses.update', $course), [
            'department_id' => $department->id,
            'course_code' => 'CS101',
            'course_name' => 'Advanced Programming',
            'description' => 'Updated course description',
            'credits' => 4,
        ])
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'course_code' => 'CS101',
            'course_name' => 'Advanced Programming',
            'credits' => 4,
        ]);
    }

    // 9. Duplicate course codes are rejected.
    public function test_duplicate_course_code_is_rejected(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeCourse($department);

        $this->post(route('courses.store'), [
            'department_id' => $department->id,
            'course_code' => 'CS101',
            'course_name' => 'Another Course',
            'description' => 'Another description',
            'credits' => 3,
        ])
            ->assertSessionHasErrors('course_code');

        $this->assertDatabaseCount('courses', 1);
    }

    // 10. Credits must be between 1 and 12.
    public function test_invalid_course_credits_are_rejected(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->post(route('courses.store'), [
            'department_id' => $department->id,
            'course_code' => 'CS102',
            'course_name' => 'Invalid Credits Course',
            'description' => 'Testing validation',
            'credits' => 13,
        ])
            ->assertSessionHasErrors('credits');

        $this->assertDatabaseMissing('courses', [
            'course_code' => 'CS102',
        ]);
    }

    // 11. Courses with enrollments cannot be deleted.
    public function test_course_with_enrollments_cannot_be_deleted(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $course = $this->makeCourse($department);

        $student = $this->makeStudent($department);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
        ]);
    }

    // 12. Courses without enrollments can be deleted.
    public function test_admin_can_delete_course_without_enrollments(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $course = $this->makeCourse($department);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }
}
