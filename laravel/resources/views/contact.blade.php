@extends('base')

@section('title', 'Обратная связь')

@section('content')
    <section class="page-card contact-card" aria-labelledby="contact-title">
        <h1 class="mb-4" id="contact-title">Обратная связь</h1>
        <x-bf::form route="contacts.store" files vertical>
            <x-bf::text name="name" label="ФИО" autocomplete="name" maxlength="100" required />
            <x-bf::email name="email" label="Адрес электронной почты" autocomplete="email" maxlength="100" required />
            <x-bf::text name="subject" label="Тема (необязательно)" maxlength="200" />
            <x-bf::textarea name="message" label="Текст обращения" rows="5" required />
            <x-bf::file name="images" label="Прикрепить изображение (необязательно)" accept=".jpg,.jpeg,.png,.gif"
                        help="JPEG, PNG или GIF. До 2 МБ." group:class="mb-4" />
            <x-bf::submit class="btn btn-primary">Отправить</x-bf::submit>
        </x-bf::form>
    </section>
@endsection
