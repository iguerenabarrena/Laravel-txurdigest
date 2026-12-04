<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $students = Student::all();
        $students = Student::orderBy('name')->get();
        $students = Student::orderBy('name')->paginate(10);

        //dd($students);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('students.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
       $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'birth_date' => ['required', 'date'],
            'city' => ['required', 'string', 'max:100'],
        ]);

        Student::create($validated);
        //Student::create ($request->all());


        return redirect()->route('students.index')->with('status', 'Ikaslea gorde da.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    //     $student = Student::find($id);
    //     return view('students.show', compact('student'));
        
    // }

     public function show(Student $student)
    {
       
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
{
    return view('students.edit', compact('student'));
}



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student),
            ],
            'birth_date' => ['required', 'date'],
            'city' => ['required', 'string', 'max:100'],
        ]);

        $student->update($validated);

        return to_route('students.show', $student)->with('status', 'Ikaslea gorde da.');
    }


    public function delete(Student $student)
    {
        return view('students.delete', compact('student'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
{
    $student->delete();

    return to_route('students.index')->with('status', 'Ikaslea ezabatu da.');
}
}
