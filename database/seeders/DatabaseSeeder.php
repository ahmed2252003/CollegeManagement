<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Departments

        $cs = Department::firstOrCreate(
            ['code' => 'CS'],
            [
                'name' => 'Computer Science',
                'description' => 'Computer Science Department',
            ]
        );

        $it = Department::firstOrCreate(
            ['code' => 'IT'],
            [
                'name' => 'Information Technology',
                'description' => 'Information Technology Department',
            ]
        );

        $business = Department::firstOrCreate(
            ['code' => 'BUS'],
            [
                'name' => 'Business Administration',
                'description' => 'Business Administration Department',
            ]
        );


        // 2. Students

        $student1 = Student::firstOrCreate(
            ['student_number' => 'STU-2026-001'],
            [
                'department_id' => $cs->id,
                'first_name' => 'Alex',
                'last_name' => 'Morgan',
                'email' => 'alex@example.com',
                'phone' => '0590000001',
                'status' => 'active',
            ]
        );

        $student2 = Student::firstOrCreate(
            ['student_number' => 'STU-2026-002'],
            [
                'department_id' => $it->id,
                'first_name' => 'Sara',
                'last_name' => 'Ahmed',
                'email' => 'sara@example.com',
                'phone' => '0590000002',
                'status' => 'active',
            ]
        );

        $student3 = Student::firstOrCreate(
            ['student_number' => 'STU-2026-003'],
            [
                'department_id' => $business->id,
                'first_name' => 'Daniel',
                'last_name' => 'Kim',
                'email' => 'daniel@example.com',
                'phone' => '0590000003',
                'status' => 'active',
            ]
        );


        // 3. Courses

        $cs101 = Course::firstOrCreate(
            ['course_code' => 'CS101'],
            [
                'department_id' => $cs->id,
                'course_name' => 'Introduction to Programming',
                'description' => 'Programming fundamentals',
                'credits' => 3,
            ]
        );

        $cs201 = Course::firstOrCreate(
            ['course_code' => 'CS201'],
            [
                'department_id' => $cs->id,
                'course_name' => 'Web Development',
                'description' => 'Web application development',
                'credits' => 3,
            ]
        );

        $it110 = Course::firstOrCreate(
            ['course_code' => 'IT110'],
            [
                'department_id' => $it->id,
                'course_name' => 'Computer Networks',
                'description' => 'Networking fundamentals',
                'credits' => 3,
            ]
        );

        $bus100 = Course::firstOrCreate(
            ['course_code' => 'BUS100'],
            [
                'department_id' => $business->id,
                'course_name' => 'Principles of Management',
                'description' => 'Introduction to management',
                'credits' => 3,
            ]
        );


        // 4. Enrollments

        $enrollments = [
            [$student1, $cs101],
            [$student1, $cs201],
            [$student2, $cs101],
            [$student2, $it110],
            [$student3, $bus100],
        ];

        foreach ($enrollments as [$student, $course]) {
            Enrollment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'semester' => 'Fall',
                    'academic_year' => '2026-2027',
                ],
                [
                    'status' => 'enrolled',
                    'enrolled_at' => '2026-09-01',
                ]
            );
        }
    }
}
