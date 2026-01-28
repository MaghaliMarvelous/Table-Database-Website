<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use App\Models\Classroom;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Guardian::factory(10)->create();

        Classroom::factory(4)
            ->hasStudents(10)
            ->create();

        Subject::factory(5)->create();


        $subjects = Subject::all();
        foreach ($subjects as $subject) {
            Teacher::factory()->create([
                'subject_id' => $subject->id,
            ]);
        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
            'role' => 'admin',
        ]);
    }
}
