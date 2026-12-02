@extends('layouts.app')

@section('title', 'Modulua editatu')

@section('content')
    <h1>Irakaslea editatu</h1>
    <form method="POST" action="{{ route('modules.update', $module) }}">
        @csrf
        @method('PUT')
        @include('modules._form')
        <button type="submit">Gorde</button>
    </form>
@endsection