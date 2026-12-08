@extends('layouts.app')

@section('title', 'Ikaslea editatu')

@section('content')
<form method="POST" action="{{ route('students.enrollments.notes.update', $student) }}">
    @csrf
    @method('PUT')

    @foreach ($modules as $module)
        <div>
            <label for="grade_{{ $module->id }}">
                {{ $module->code }} - {{ $module->name }}
            </label>
            <input 
                type="number" 
                min="0" 
                max="10" 
                name="grades[{{ $module->id }}]" 
                value="{{ old('grades.' . $module->id, $module->pivot->grade) }}"
            >
            @error('grades.' . $module->id)
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <button type="submit">Gorde notak</button>
</form>
@endsection