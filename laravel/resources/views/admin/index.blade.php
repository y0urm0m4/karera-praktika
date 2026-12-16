@extends('base')

@section('title', 'Панель администратора')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="mb-0">Панель администратора</h1>
        <a class="btn btn-outline-primary" href="{{ route('admin.users') }}">Пользователи</a>
    </div>
    <livewire:admin-filtration />
@endsection
