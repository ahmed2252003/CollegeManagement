<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentAccountTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    private function createStudent(): Student
    {
        $unique = uniqid();

        $department = Department::create([
            'name' => 'Student Accounts '.$unique,
            'code' => 'SA'.$unique,
            'description' => 'Student Account Testing',
        ]);

        return Student::create([
            'department_id' => $department->id,
            'student_number' => 'STU-'.$unique,
            'first_name' => 'Alex',
            'last_name' => 'Morgan',
            'email' => 'student-'.$unique.'@example.com',
            'phone' => '0590000001',
            'date_of_birth' => '2000-01-15',
            'address' => 'Nablus',
            'status' => 'active',
        ]);
    }

    public function test_admin_can_create_student_portal_account(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        $this->actingAs($admin)
            ->post(route('students.account.store', $student), [
                'password' => 'StudentPass123',
                'password_confirmation' => 'StudentPass123',
            ])
            ->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success');

        $user = User::where('email', $student->email)
            ->firstOrFail();

        $this->assertSame(
            $student->id,
            $user->student_id
        );

        $this->assertFalse($user->is_admin);

        $this->assertTrue(
            Hash::check('StudentPass123', $user->password)
        );
    }

    public function test_admin_cannot_create_duplicate_student_account(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        $existingUser = User::factory()->create([
            'email' => $student->email,
        ]);

        $existingUser->forceFill([
            'student_id' => $student->id,
        ])->save();

        $this->actingAs($admin)
            ->from(route('students.show', $student))
            ->post(route('students.account.store', $student), [
                'password' => 'StudentPass123',
                'password_confirmation' => 'StudentPass123',
            ])
            ->assertSessionHasErrors('account');

        $this->assertDatabaseCount('users', 2);
    }

    public function test_account_creation_rejects_email_already_used_by_another_user(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        User::factory()->create([
            'email' => $student->email,
        ]);

        $this->actingAs($admin)
            ->from(route('students.show', $student))
            ->post(route('students.account.store', $student), [
                'password' => 'StudentPass123',
                'password_confirmation' => 'StudentPass123',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', [
            'student_id' => $student->id,
        ]);
    }

    public function test_student_cannot_create_another_student_account(): void
    {
        $student = $this->createStudent();
        $anotherStudent = $this->createStudent();

        $studentUser = User::factory()->create();

        $studentUser->forceFill([
            'student_id' => $student->id,
        ])->save();

        $this->actingAs($studentUser)
            ->post(route('students.account.store', $anotherStudent), [
                'password' => 'StudentPass123',
                'password_confirmation' => 'StudentPass123',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', [
            'student_id' => $anotherStudent->id,
        ]);
    }

    public function test_guest_cannot_create_student_account(): void
    {
        $student = $this->createStudent();

        $this->post(route('students.account.store', $student), [
            'password' => 'StudentPass123',
            'password_confirmation' => 'StudentPass123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', [
            'student_id' => $student->id,
        ]);
    }
}
