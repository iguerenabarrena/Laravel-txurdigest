<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;


class TeacherController extends Controller
{
    public function index()
    {
        //
        // $Teachers = Teacher::all();
        $teachers = Teacher::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('teachers.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
       $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:Teachers,email'],
        ]);

        Teacher::create($validated);
        //Teacher::create ($request->all());


        return redirect()->route('teachers.index')->with('status', 'Irakaslea gorde da.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    //     $Teacher = Teacher::find($id);
    //     return view('Teachers.show', compact('Teacher'));
        
    // }

     public function show(Teacher $teacher)
    {
       
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
{
    return view('teachers.edit', compact('teacher'));
}



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('Teachers', 'email')->ignore($teacher),
            ],
        ]);

        $teacher->update($validated);

        return to_route('teachers.show', $teacher)->with('status', 'Ikaslea gorde da.');
    }


    public function delete(Teacher $teacher)
    {
        return view('teachers.delete', compact('teacher'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $Teacher)
    {
        $Teacher->delete();

        return to_route('teachers.index')->with('status', 'Ikaslea ezabatu da.');
    }
}
