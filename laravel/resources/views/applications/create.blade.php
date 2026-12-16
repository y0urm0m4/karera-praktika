@extends('base')

@section('title', 'Новая заявка')

@section('content')
    <section class="page-card application-form" aria-labelledby="create-title">
        <h1 class="mb-4" id="create-title">Новая заявка</h1>
        <x-bf::form route="applications.store" vertical>
            <x-bf::text name="program_name" label="Название стажировки или программы" maxlength="200" required />
            <x-bf::date name="desired_start_date" label="Желаемая дата начала" :min="$minDate" required />
            <x-bf::select name="payment_method_id" label="Способ оплаты" :choices="['' => 'Без оплаты'] + $paymentMethods"
                          group:class="mb-4" />
            <div class="d-flex flex-wrap gap-2">
                <x-bf::submit class="btn btn-primary">Отправить</x-bf::submit>
                <a class="btn btn-outline-primary" href="{{ route('applications.index') }}">Мои заявки</a>
            </div>
        </x-bf::form>
    </section>
@endsection
