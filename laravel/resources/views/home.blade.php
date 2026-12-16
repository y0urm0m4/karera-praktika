@extends('base')

@section('title', 'Главная')

@section('content')
    <section class="page-card">
        <h1>Стажировки и обучающие программы</h1>
        <p>«Карьера.Практика» помогает подать заявку на стажировку или обучение и узнать результат её рассмотрения.</p>
        <a class="btn btn-primary mt-2" href="{{ route('applications.create') }}">Подать заявку</a>
    </section>
@endsection
