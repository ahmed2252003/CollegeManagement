<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsManagementTest extends TestCase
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

    // Create a department.
    private function makeDepartment(
        string $code = 'CS',
        string $name = 'Computer Science'
    ): Department {
        return Department::create([
            'name' => $name,
            'code' => $code,
            'description' => $name . ' Department',
        ]);
    }

    // Create a student.
    private function makeStudent(
        Department $department,
        string $number = 'STU-001',
        array $overrides = []
    ): Student {
        return Student::create(array_merge([
            'department_id' => $department->id,
            'student_number' => $number,
            'first_name' => 'Alex',
            'last_name' => 'Morgan',
            'email' => strtolower($number) . '@example.com',
            'phone' => '0590000001',
            'status' => 'active',
        ], $overrides));
    }

    // Create a course.
    private function makeCourse(
        Department $department,
        string $code = 'CS101',
        array $overrides = []
    ): Course {
        return Course::create(array_merge([
            'department_id' => $department->id,
            'course_code' => $code,
            'course_name' => 'Introduction to Programming',
            'description' => 'Programming fundamentals',
            'credits' => 3,
        ], $overrides));
    }

    // Create an enrollment.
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


    // 1. Admin can view reports and aggregated statistics.
    public function test_admin_can_view_reports_and_statistics(): void
    {
        $this->signInAdmin();

        $cs = $this->makeDepartment();

        $it = $this->makeDepartment(
            'IT',
            'Information Technology'
        );

        $alex = $this->makeStudent($cs, 'STU-001');

        $sara = $this->makeStudent(
            $it,
            'STU-002',
            [
                'first_name' => 'Sara',
                'last_name' => 'Ahmed',
                'status' => 'graduated',
            ]
        );

        $csCourse = $this->makeCourse($cs);

        $itCourse = $this->makeCourse(
            $it,
            'IT101',
            ['course_name' => 'Computer Networks']
        );

        $this->makeEnrollment($alex, $csCourse);

        $this->makeEnrollment($sara, $itCourse, [
            'semester' => 'Spring',
            'status' => 'completed',
            'enrolled_at' => '2027-02-01',
        ]);

        $this->makeEnrollment($alex, $itCourse, [
            'status' => 'dropped',
        ]);

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertViewHas('totals', function ($totals) {
                return $totals['students'] === 2
                    && $totals['courses'] === 2
                    && $totals['departments'] === 2
                    && $totals['enrollments'] === 3
                    && $totals['unique_students'] === 2;
            })
            ->assertViewHas(
                'enrollmentStatusCounts',
                function ($counts) {
                    return (int) $counts->get('enrolled', 0) === 1
                        && (int) $counts->get('completed', 0) === 1
                        && (int) $counts->get('dropped', 0) === 1;
                }
            )
            ->assertViewHas(
                'studentStatusCounts',
                function ($counts) {
                    return (int) $counts->get('active', 0) === 1
                        && (int) $counts->get('graduated', 0) === 1;
                }
            )
            ->assertViewHas('topCourses', function ($courses) {
                return $courses->count() === 2
                    && $courses->first()['total'] === 2;
            });
    }


    // 2. Admin can filter report enrollments.
    public function test_admin_can_filter_report_enrollments(): void
    {
        $this->signInAdmin();

        $cs = $this->makeDepartment();

        $it = $this->makeDepartment(
            'IT',
            'Information Technology'
        );

        $alex = $this->makeStudent($cs, 'STU-001');

        $sara = $this->makeStudent(
            $it,
            'STU-002',
            ['first_name' => 'Sara']
        );

        $csCourse = $this->makeCourse($cs);

        $itCourse = $this->makeCourse(
            $it,
            'IT101',
            ['course_name' => 'Computer Networks']
        );

        $expected = $this->makeEnrollment($alex, $csCourse);

        $this->makeEnrollment($sara, $itCourse, [
            'status' => 'completed',
            'semester' => 'Spring',
        ]);

        $this->get(route('reports.index', [
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'enrollment_status' => 'enrolled',
            'student_status' => 'active',
            'department_id' => $cs->id,
            'course_id' => $csCourse->id,
            'date_from' => '2026-09-01',
            'date_to' => '2026-12-31',
        ]))
            ->assertOk()
            ->assertViewHas(
                'recentEnrollments',
                function ($enrollments) use ($expected) {
                    return $enrollments->total() === 1
                        && $enrollments->items()[0]->id === $expected->id;
                }
            );
    }


    // 3. Invalid report filters are rejected.
    public function test_invalid_report_filters_are_rejected(): void
    {
        $this->signInAdmin();

        $this->from(route('reports.index'))
            ->get(route('reports.index', [
                'academic_year' => '2026',
                'enrollment_status' => 'unknown',
                'student_status' => 'unknown',
                'date_from' => '2026-12-01',
                'date_to' => '2026-11-01',
            ]))
            ->assertSessionHasErrors([
                'academic_year',
                'enrollment_status',
                'student_status',
                'date_to',
            ]);
    }


    // 4. Admin can export students as CSV.
    // Also checks CSV formula-injection protection.
    public function test_admin_can_export_students_as_csv(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $this->makeStudent($department, 'STU-001', [
            'first_name' => 'Alex',
            'email' => 'alex@example.com',
        ]);

        $this->makeStudent($department, 'STU-002', [
            'first_name' => '=HYPERLINK("https://example.com","Click")',
            'last_name' => 'Test',
            'email' => 'formula@example.com',
        ]);

        $response = $this->get(
            route('reports.students.export')
        );

        $response->assertOk()
            ->assertHeader(
                'content-type',
                'text/csv; charset=UTF-8'
            );

        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);


        $csvWithoutBom = substr($csv, 3);
        $headerLine = strtok($csvWithoutBom, "\r\n");

        $header = str_getcsv($headerLine, ',', '"', '\\');

        $this->assertSame([
            'Student Number',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Department',
            'Status',
            'Date of Birth',
            'Registered At',
        ], $header);


        $this->assertStringContainsString(
            'alex@example.com',
            $csv
        );

        $this->assertStringContainsString(
            "'=HYPERLINK",
            $csv
        );
    }


    // 5. Student CSV respects search and department filters.
    public function test_student_csv_export_respects_filters(): void
    {
        $this->signInAdmin();

        $cs = $this->makeDepartment();

        $it = $this->makeDepartment(
            'IT',
            'Information Technology'
        );

        $this->makeStudent($cs, 'STU-001', [
            'first_name' => 'Alex',
            'last_name' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

        $this->makeStudent($it, 'STU-002', [
            'first_name' => 'Sara',
            'last_name' => 'Ahmed',
            'email' => 'sara@example.com',
        ]);

        $response = $this->get(route('reports.students.export', [
            'search' => 'Alex Morgan',
            'department_id' => $cs->id,
            'student_status' => 'active',
        ]));

        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString(
            'alex@example.com',
            $csv
        );

        $this->assertStringNotContainsString(
            'sara@example.com',
            $csv
        );
    }


    // 6. Admin can export enrollments as CSV.
    public function test_admin_can_export_enrollments_as_csv(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $student = $this->makeStudent($department);

        $course = $this->makeCourse($department);

        $this->makeEnrollment($student, $course);

        $response = $this->get(
            route('reports.enrollments.export')
        );

        $response->assertOk()
            ->assertHeader(
                'content-type',
                'text/csv; charset=UTF-8'
            );

        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);


        $csvWithoutBom = substr($csv, 3);
        $headerLine = strtok($csvWithoutBom, "\r\n");

        $header = str_getcsv($headerLine, ',', '"', '\\');

        $this->assertSame([
            'Student Number',
            'Student First Name',
            'Student Last Name',
            'Student Email',
            'Student Department',
            'Course Code',
            'Course Name',
            'Course Department',
            'Semester',
            'Academic Year',
            'Enrollment Status',
            'Enrolled At',
        ], $header);


        $this->assertStringContainsString(
            'STU-001',
            $csv
        );

        $this->assertStringContainsString(
            'CS101',
            $csv
        );

        $this->assertStringContainsString(
            '2026-2027',
            $csv
        );
    }


    // 7. Enrollment CSV respects report filters.
    public function test_enrollment_csv_export_respects_filters(): void
    {
        $this->signInAdmin();

        $department = $this->makeDepartment();

        $student = $this->makeStudent($department);

        $course = $this->makeCourse($department);

        $this->makeEnrollment($student, $course, [
            'status' => 'completed',
        ]);

        $this->makeEnrollment($student, $course, [
            'semester' => 'Spring',
            'academic_year' => '2027-2028',
            'status' => 'dropped',
        ]);

        $response = $this->get(
            route('reports.enrollments.export', [
                'enrollment_status' => 'completed',
                'academic_year' => '2026-2027',
            ])
        );

        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString(
            '2026-2027',
            $csv
        );

        $this->assertStringContainsString(
            'completed',
            $csv
        );

        $this->assertStringNotContainsString(
            '2027-2028',
            $csv
        );
    }


    // 8. Guests cannot access reports or exports.
    public function test_guest_cannot_access_reports_or_exports(): void
    {
        $this->get(route('reports.index'))
            ->assertRedirect(route('login'));

        $this->get(route('reports.students.export'))
            ->assertRedirect(route('login'));

        $this->get(route('reports.enrollments.export'))
            ->assertRedirect(route('login'));
    }


    // 9. Non-admin users cannot access reports or exports.
    public function test_non_admin_cannot_access_reports_or_exports(): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'is_admin' => false,
        ])->save();

        $this->actingAs($user);

        $this->get(route('reports.index'))
            ->assertForbidden();

        $this->get(route('reports.students.export'))
            ->assertForbidden();

        $this->get(route('reports.enrollments.export'))
            ->assertForbidden();
    }
}
