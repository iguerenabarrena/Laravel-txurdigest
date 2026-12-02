@extends('layouts.app')

@section('title', 'Moduluen zerrenda')

@section('content')
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    <h1>Irakasleen zerrenda</h1>
    <a href="{{ route('modules.create') }}">Irakasle berria</a>
    <ul>
        @forelse ($modules as $module)
            <li>
                <a href="{{ route('modules.show', $module) }}">{{ $module->name }}</a>
                . Irakaslea: {{ $module->teacher->name }}
                
            </li>
        @empty
            <li>Ez dago erregistrorik.</li>
        @endforelse
    </ul>
    <div class="modules-pagination">
    {{ $modules->links() }}
</div>
@endsection