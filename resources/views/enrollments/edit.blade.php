@extends('layouts.app')

@section('title', 'Matrikulak editatu')

@section('content')
    <h1>{{ $student->name }} · Matrikulak editatu</h1>

    <form method="POST" action="{{ route('students.enrollments.update', $student) }}">
        @csrf
        @method('PUT')

        <fieldset>
            <legend>Moduluak</legend>
            @forelse ($modules as $module)
                <label for="module_id_{{ $module->id }}">
                    <input type="checkbox" id="module_id_{{ $module->id }}" name="module_id[]"
                        value="{{ $module->id }}" @checked(in_array($module->id, $enrolledModuleIds))>
                    {{ $module->code }} · {{ $module->name }}
                </label>
            @empty
                <p>Ez dago modulurik. Sortu modulu bat lehenik.</p>
            @endforelse
        </fieldset>

        <button type="submit">Gorde</button>
        <a href="{{ route('students.show', $student) }}">Utzi</a>
    </form>
@endsection