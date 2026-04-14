@extends('layouts.default')
@section('title', 'Mostrar usuário')

@section('content')
    <h1>Mostrar usuário: {{$user->name}}</h1>

    @php
        $isAdmin = true;
    @endphp

    @if($isAdmin)
        <div>O usuário é um administrador.</div>
    @else
        <div>O usuário não é um administrador.</div>
    @endif
@endsection
