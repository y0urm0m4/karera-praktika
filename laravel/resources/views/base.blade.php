<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Карьера.Практика</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/karera.css') }}">
</head>
<body>
    <a class="skip-link visually-hidden-focusable" href="#main-content">К содержанию</a>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg container" aria-label="Основное меню">
            <a class="navbar-brand" href="{{ route('home') }}">Карьера.Практика</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-navigation"
                    aria-controls="site-navigation" aria-expanded="false" aria-label="Меню">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <div class="collapse navbar-collapse" id="site-navigation">
                <ul class="navbar-nav mx-lg-auto py-2 py-lg-0 gap-lg-2">
                    @foreach (['home' => 'Главная', 'applications.index' => 'Мои заявки', 'applications.create' => 'Подать заявку', 'contacts.index' => 'Обратная связь'] as $name => $label)
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs($name)]) href="{{ route($name) }}"
                               @if(request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                    @can('manage-applications')
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs('admin.index')]) href="{{ route('admin.index') }}"
                               @if(request()->routeIs('admin.index')) aria-current="page" @endif>Админ-панель</a>
                        </li>
                    @endcan
                </ul>
                <div class="d-flex flex-wrap align-items-center gap-2 pb-2 pb-lg-0">
                    @auth
                        <span class="auth-name text-break">{{ auth()->user()->full_name }}</span>
                        <x-bf::form route="logout">
                            <x-bf::submit class="btn btn-outline-primary">Выйти</x-bf::submit>
                        </x-bf::form>
                    @else
                        <a class="btn btn-outline-primary" href="{{ route('login') }}"
                           @if(request()->routeIs('login')) aria-current="page" @endif>Войти</a>
                        <a class="btn btn-primary" href="{{ route('register') }}"
                           @if(request()->routeIs('register')) aria-current="page" @endif>Регистрация</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main class="container site-content" id="main-content">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
