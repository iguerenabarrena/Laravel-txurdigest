@extends('layouts.app')

@section('title', 'Irakaslea · Fitxa')

@section('content')

@if (session('status'))
    <p class="status">{{ session('status') }}</p>
@endif
    <h1>{{ $teacher->name }}</h1>
    <p>Helbide elektronikoa: {{ $teacher->email }}</p>
    <h2>Esleitutako moduluak</h2>
    <ul>
        @forelse ($teacher->modules as $module)
            <li><a href="{{ route('modules.show', $module) }}">{{ $module->name }}</a></li>
        @empty
            <li>Irakasleak ez du modulurik esleituta.</li>
        @endforelse
    </ul>
    
     <a href="{{ route('teachers.edit', $teacher) }}">Editatu</a>&nbsp;|&nbsp;
    <a href="{{ route('teachers.delete', $teacher) }}">Ezabatu</a>&nbsp;|&nbsp; 
    <a href="{{ route('teachers.index') }}">Itzuli zerrendara</a>
@endsection
