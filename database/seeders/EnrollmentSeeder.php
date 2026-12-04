<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Student;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $jon = Student::where('email', 'jon@example.test')->firstOrFail();
        $ane = Student::where('email', 'ane@example.test')->firstOrFail();
        $dws = Module::where('code', 'DIW')->firstOrFail();
        $dwc = Module::where('code', 'DAW')->firstOrFail();

        $dws->students()->attach([$jon->id, $ane->id]);
        $dwc->students()->attach([$jon->id]);
    }
}
