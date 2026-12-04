@extends('layouts.app')

@section('title', 'Modulua · Fitxa')

@section('content')

@if (session('status'))
    <p class="status">{{ session('status') }}</p>
@endif
    <h1>{{ $module->code }}</h1>
    <p>Izena: {{ $module->name }}</p>
    Irakaslea:
    <a href="{{ route('teachers.show', $module->teacher) }}">
        {{ $module->teacher->name }}
    </a><br>
    <ul>
        <h2>Matrikulatutako ikasleak</h2>
        <ul>
            @forelse ($module->students as $student)
                <li><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></li>
            @empty
                <li>Ez dago matrikulatutako ikaslerik.</li>
            @endforelse
        </ul>
    </ul>
     <a href="{{ route('modules.edit', $module) }}">Editatu</a>&nbsp;|&nbsp;
    <a href="{{ route('modules.delete', $module) }}">Ezabatu</a>&nbsp;|&nbsp; 
    <a href="{{ route('modules.index') }}">Itzuli zerrendara</a>

@endsection
