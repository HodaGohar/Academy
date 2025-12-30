<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\LessonContent;
use App\Models\User;
use App\Models\Curriculum;
use App\Models\Stage;
use App\Models\Grade;
use App\Models\Term;
use App\Models\Subject;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory(1);

        $this->call(RolesTableSeeder::class);

        // Example hierarchy: 2 curricula, each with 2 stages, each with 2 grades, each with 2 terms, each with 2 subjects
        Curriculum::factory(2)
            ->has(
                Stage::factory(2)
                    ->has(
                        Grade::factory(2)
                            ->has(
                                Term::factory(2)
                                    ->has(
                                        Subject::factory(2)
                                            ->has(
                                                Course::factory(3)
                                                ->has(
                                                    Lesson::factory(2)
                                                    ->has(
                                                        LessonContent::factory(1)
                                                    )
                                                )
                                            )
                                    )
                            )
                    )
            )
            ->create();

        // Create admin user with admin role
        $admin = User::factory()->create([
            'fname' => 'Admin',
            'lname' => 'User',
            'email' => 'admin@academyHub.com',
            'password' => Hash::make('12345678'),
            'type' => User::TEACHER,
        ]);
        $admin->assignRole('admin');
    }
}
