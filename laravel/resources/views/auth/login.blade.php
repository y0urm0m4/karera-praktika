@extends('base')

@section('title', 'Вход')

@section('content')
    <section class="page-card auth-card" aria-labelledby="login-title">
        <h1 class="mb-4" id="login-title">Вход</h1>
        <x-bf::form route="login.store" vertical>
            <x-bf::text name="login" label="Логин" autocomplete="username" maxlength="50" required />
            <x-bf::password name="password" label="Пароль" autocomplete="current-password" required />
            <x-bf::submit class="btn btn-primary w-100 mt-2">Войти</x-bf::submit>
        </x-bf::form>
        <p class="mt-4 mb-0">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
    </section>
@endsection
