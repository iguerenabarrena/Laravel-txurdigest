<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Module;
use App\Models\Enrollment;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(StudentSeeder::class);

        // if (Student::count() < 20) {
        // Student::factory()->count(20 - Student::count())->create();

        // //Student::factory(20)->create();
        // }
        Teacher::factory(10)->create();
        $this->call([
                ModuleSeeder::class,
            ]);

        $this->call([
                EnrollmentSeeder::class,
            ]);
        }
        

}
