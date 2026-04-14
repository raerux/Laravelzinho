@extends('layouts.default')
@section('title', 'Lista de usuários')

@section('content')
    <h1 class="title">{{$greeting}}</h1>
    <img width="100" src="{{ Vite::asset('resources/images/laravel.png') }}" alt="Laravel Logo">
    @foreach(@$users as $user)
        <div class="user-name">{{$user->name}}</div>
    @endforeach
@endsection
