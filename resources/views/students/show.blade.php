@extends('layouts.app')

@section('title', 'Ikaslea · Fitxa')

@section('content')

@if (session('status'))
    <p class="status">{{ session('status') }}</p>
@endif
    <h1>{{ $module->name }}</h1>
    <p>Helbide elektronikoa: {{ $module->email }}</p>
    <p>Jaiotze-data: {{ $student->birth_date }}</p>
    <p>Udalerria: {{ $student->city }}</p>
     <a href="{{ route('students.edit', $student) }}">Editatu</a>&nbsp;|&nbsp;
    <a href="{{ route('students.delete', $student) }}">Ezabatu</a>&nbsp;|&nbsp; 
    <a href="{{ route('students.index') }}">Itzuli zerrendara</a>
@endsection
