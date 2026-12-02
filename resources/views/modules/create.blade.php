@extends('layouts.app')

@section('title', 'Modulu berria')

@section('content')
    <h1>Irakasle berria</h1>
    <form method="POST" action="{{ route('modules.store') }}">
        @csrf
        @include('modules._form')
        <button type="submit">Gorde</button>
    </form>
    @if ($errors->any())
    <ul class="error" role="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
@endsection