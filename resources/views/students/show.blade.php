@extends('layouts.app')

@section('title', 'Ikaslea · Fitxa')

@section('content')

@if (session('status'))
    <p class="status">{{ session('status') }}</p>
@endif
    <h1>{{ $student->name }}</h1>
    <p>Helbide elektronikoa: {{ $student->email }}</p>
    <p>Jaiotze-data: {{ $student->birth_date }}</p>
    <p>Udalerria: {{ $student->city }}</p>
    <h2>Matrikulatutako moduluak</h2>
    <ul>
        @forelse ($student->modules as $module)
            <li><a href="{{ route('modules.show', $module) }}">{{ $module->name }}</a></li>
        @empty
            <li>Ikaslea ez dago inongo modulutan matrikulatuta.</li>
        @endforelse
    </ul>
    <a href="{{ route('students.enrollments.notes', $student) }}">Ikusi notak</a>
     <a href="{{ route('students.edit', $student) }}">Editatu</a>&nbsp;|&nbsp;
    <a href="{{ route('students.delete', $student) }}">Ezabatu</a>&nbsp;|&nbsp; 
    <a href="{{ route('students.index') }}">Itzuli zerrendara</a>
    
@endsection
