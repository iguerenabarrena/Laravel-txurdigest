@extends('layouts.app')

@section('title', 'Ikasleen zerrenda')

@section('content')
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>Ikasleen zerrenda</h1>
    <a href="{{ route('students.create') }}">Ikasle berria</a>
    <ul>
        @forelse ($students as $student)
            <li>
                <a href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
                · {{ $student->city }} . 
                <a href="{{ route('students.enrollments.edit', $student) }}">Matrikulak editatu</a>
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse
    </ul>
    <div class="students-pagination">
    {{ $students->links() }}
</div>
@endsection