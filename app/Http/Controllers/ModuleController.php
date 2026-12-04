<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $modules = Module::with('teacher')->orderBy('name')->get();
        $modules = Module::orderBy('name')->paginate(10);

        return view('modules.index', compact('modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $teachers = Teacher::orderBy('name')->get();
        return view('modules.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' =>[
                'required', 
                'string', 
                'max:20', 
                'unique:modules,code'],
            'teacher_id' => ['required','exists:teachers,id'],
        ]);

        Module::create($validated);
        return redirect()->route('modules.index')->with('status', 'Modulua gorde da.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Module $module)
    {
        //
        return view('modules.show', compact('module'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        //
        $teachers = Teacher::orderBy('name')->get();
        return view('modules.edit', compact('teachers', 'module'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        //
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' =>[
                'required', 
                'string', 
                'max:20', 
                Rule::unique('modules', 'code')->ignore($module),],
            'teacher_id' => ['required','exists:teachers,id'],
        ]);

        $module->update($validated);

        return to_route('modules.show', $module)->with('status', 'Modulua gorde da.');

    }

    public function delete(Module $module)
    {
        return view('modules.delete', compact('module'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        //
        $module->delete();

        return to_route('modules.index')->with('status', 'Modulua ezabatu da.');
    }
}
