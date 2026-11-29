<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createStudentAccount(
        array $studentOverrides = [],
        array $userOverrides = []
    ): array {
        $unique = uniqid();

        $department = Department::create([
            'name' => 'Computer Science '.$unique,
            'code' => 'CS-'.$unique,
            'description' => 'Computer Science Department',
        ]);

        $student = Student::create(array_merge([
            'department_id' => $department->id,
            'student_number' => 'STU-'.uniqid(),
            'first_name' => 'Alex',
            'last_name' => 'Morgan',
            'email' => uniqid().'@example.com',
            'phone' => '0590000001',
            'date_of_birth' => '2000-01-15',
            'address' => 'Nablus',
            'status' => 'active',
        ], $studentOverrides));

        $user = User::factory()->create(array_merge([
            'email' => $student->email,
            'password' => 'password',
            'is_admin' => false,
        ], $userOverrides));

        $user->forceFill([
            'student_id' => $student->id,
        ])->save();

        return [$user, $student, $department];
    }

    public function test_student_can_access_all_portal_pages(): void
    {
        [$user] = $this->createStudentAccount();

        $this->actingAs($user);

        $this->get(route('portal.dashboard'))
            ->assertOk();

        $this->get(route('portal.courses'))
            ->assertOk();

        $this->get(route('portal.profile.edit'))
            ->assertOk();
    }

    public function test_student_can_only_see_their_own_courses(): void
    {
        [$user, $student, $department] = $this->createStudentAccount();

        [, $otherStudent] = $this->createStudentAccount([
            'student_number' => 'STU-OTHER-'.uniqid(),
        ]);

        $ownCourse = Course::create([
            'department_id' => $department->id,
            'course_code' => 'OWN101',
            'course_name' => 'My Programming Course',
            'description' => 'My course',
            'credits' => 3,
        ]);

        $otherCourse = Course::create([
            'department_id' => $department->id,
            'course_code' => 'OTHER101',
            'course_name' => 'Another Student Course',
            'description' => 'Other course',
            'credits' => 3,
        ]);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $ownCourse->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ]);

        Enrollment::create([
            'student_id' => $otherStudent->id,
            'course_id' => $otherCourse->id,
            'semester' => 'Fall',
            'academic_year' => '2026-2027',
            'status' => 'enrolled',
            'enrolled_at' => '2026-09-01',
        ]);

        $this->actingAs($user)
            ->get(route('portal.courses'))
            ->assertOk()
            ->assertSee('OWN101')
            ->assertDontSee('OTHER101');
    }

    public function test_inactive_student_cannot_access_portal(): void
    {
        [$user] = $this->createStudentAccount([
            'status' => 'inactive',
        ]);

        $this->actingAs($user)
            ->get(route('portal.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_student_portal(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('portal.dashboard'))
            ->assertForbidden();
    }

    public function test_student_cannot_access_admin_pages(): void
    {
        [$user] = $this->createStudentAccount();

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertForbidden();
    }

    public function test_student_can_update_their_own_profile(): void
    {
        [$user, $student] = $this->createStudentAccount();

        $this->actingAs($user)
            ->put(route('portal.profile.update'), [
                'first_name' => 'Alexandra',
                'last_name' => 'Morgan',
                'phone' => '0591234567',
                'date_of_birth' => '2001-05-10',
                'address' => 'Ramallah',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'first_name' => 'Alexandra',
            'phone' => '0591234567',
            'address' => 'Ramallah',
        ]);
    }

    public function test_student_cannot_change_protected_student_fields(): void
    {
        [$user, $student] = $this->createStudentAccount();

        [, $otherStudent] = $this->createStudentAccount([
            'student_number' => 'STU-OTHER-'.uniqid(),
        ]);

        $this->actingAs($user)
            ->put(route('portal.profile.update'), [
                'first_name' => 'Alex',
                'last_name' => 'Morgan',
                'phone' => '0591234567',
                'student_id' => $otherStudent->id,
                'status' => 'graduated',
                'department_id' => $otherStudent->department_id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('students', [
            'id' => $otherStudent->id,
            'status' => 'active',
        ]);
    }

    public function test_student_can_change_password(): void
    {
        [$user] = $this->createStudentAccount();

        $this->actingAs($user)
            ->put(route('portal.profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ])
            ->assertRedirect();

        $user->refresh();

        $this->assertTrue(
            Hash::check('NewPassword123', $user->password)
        );
    }

    public function test_student_cannot_change_password_with_wrong_current_password(): void
    {
        [$user] = $this->createStudentAccount();

        $this->actingAs($user)
            ->put(route('portal.profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ])
            ->assertSessionHasErrors('current_password');

        $user->refresh();

        $this->assertTrue(
            Hash::check('password', $user->password)
        );
    }

    public function test_active_student_can_login_to_portal(): void
    {
        [$user] = $this->createStudentAccount();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_student_cannot_login(): void
    {
        [$user] = $this->createStudentAccount([
            'status' => 'inactive',
        ]);

        $this->from('/login')
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_login_to_admin_dashboard(): void
    {
        $admin = User::factory()->create();

        $admin->forceFill([
            'is_admin' => true,
        ])->save();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_page_displays_correct_student_and_admin_content(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('<title>Sign In | CollegeMS</title>', false)
            ->assertSee('<h1>Sign in to CollegeMS</h1>', false)
            ->assertSee('Authorized administrators and active students')
            ->assertDontSee('Administrator sign in');

        $html = $response->getContent();

        preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $html, $head);
        preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $html, $body);

        $this->assertNotEmpty($head);
        $this->assertNotEmpty($body);

        $this->assertStringNotContainsString('<h1>', $head[1]);
        $this->assertStringContainsString(
            '<h1>Sign in to CollegeMS</h1>',
            $body[1]
        );
    }
}
