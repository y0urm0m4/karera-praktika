@extends('base')

@section('title', 'Регистрация')

@section('content')
    <section class="page-card auth-card" aria-labelledby="register-title">
        <h1 class="mb-4" id="register-title">Регистрация</h1>
        <livewire:register-validation />
        <p class="mt-4 mb-0">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </section>
@endsection
