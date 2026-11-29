<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAccountController extends Controller
{
    public function store(Request $request, Student $student): RedirectResponse
    {
        // 1. Make sure only administrators can create student accounts
        abort_unless($request->user()?->is_admin, 403);

        // 2. Check whether the student already has an account
        if ($student->user()->exists()) {
            return back()->withErrors([
                'account' => 'This student already has a portal account.',
            ]);
        }

        // 3. Make sure the student has an email address
        if (blank($student->email)) {
            return back()->withErrors([
                'email' => 'This student does not have an email address.',
            ]);
        }

        // 4. Validate the password
        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // 5. Check whether the email is already used by another user
        if (User::where('email', $student->email)->exists()) {
            return back()->withErrors([
                'email' => 'This email address is already registered.',
            ]);
        }

        // 6. Create the student user account
        $user = new User();

        $user->name = $student->first_name . ' ' . $student->last_name;
        $user->email = $student->email;
        $user->password = Hash::make($validated['password']);

        // 7. Link the user account to the student
        $user->forceFill([
            'student_id' => $student->id,
        ]);

        $user->save();

        // 8. Redirect back to the student details page
        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student portal account created successfully.');
    }
}