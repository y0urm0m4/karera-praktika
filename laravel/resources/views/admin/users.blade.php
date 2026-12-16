@extends('base')

@section('title', 'Пользователи')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="mb-0">Пользователи</h1>
        <a class="btn btn-outline-primary" href="{{ route('admin.index') }}">К заявкам</a>
    </div>

    <div class="table-responsive border rounded-3 bg-white" role="region" aria-label="Пользователи">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">ФИО</th>
                    <th scope="col">Логин</th>
                    <th scope="col">Состояние</th>
                    <th scope="col">Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <th scope="row" class="text-break">{{ $user->full_name }}</th>
                        <td class="text-break">{{ $user->login }}</td>
                        <td>{{ $user->trashed() ? 'Заблокирован' : 'Активен' }}</td>
                        <td>
                            @if ($user->is(auth()->user()))
                                Текущий аккаунт
                            @elseif ($user->trashed())
                                <x-bf::form :route="['admin.users.restore', $user->id]" method="patch">
                                    <x-bf::submit class="btn btn-outline-primary btn-sm">Восстановить</x-bf::submit>
                                </x-bf::form>
                            @else
                                <x-bf::form :route="['admin.users.delete', $user->id]" method="delete">
                                    <x-bf::submit class="btn btn-outline-danger btn-sm">Заблокировать</x-bf::submit>
                                </x-bf::form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
