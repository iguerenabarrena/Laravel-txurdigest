<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function edit(Student $student)
    {
        $modules = Module::orderBy('name')->get();
        //todos los ids de los modulos que el estudiante esta matriculado
        $enrolledModuleIds = $student->modules()->pluck('modules.id')->all();

        return view('enrollments.edit', compact('student', 'modules', 'enrolledModuleIds'));
    }

    public function update(Request $request, Student $student)
    {
        //txekeatuta dauden moduluak jarri eta ez daudenak kendu
        $student->modules()->sync($request->input('module_id', []));

        return to_route('students.show', $student)->with('status', 'Matrikulak gorde dira.');
    }
}