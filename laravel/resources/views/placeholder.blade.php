@extends('base')

@section('title', $pageTitle)

@section('content')
    <section class="page-card">
        <h1>{{ $pageTitle }}</h1>
        <p class="mb-0">{{ $pageDescription }}</p>
    </section>
@endsection
