@extends('base')

@section('title', 'Мои заявки')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="mb-0">Мои заявки</h1>
        <a class="btn btn-primary" href="{{ route('applications.create') }}">Подать заявку</a>
    </div>

    <div class="vstack gap-3">
        @forelse ($applications as $application)
            <article class="page-card p-4">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                    <h2 class="text-break mb-0">{{ $application->program_name }}</h2>
                    <span class="badge application-status">{{ $application->status->name }}</span>
                </div>
                <dl class="row gy-2 mb-0">
                    <div class="col-sm-6">
                        <dt>Желаемая дата начала</dt>
                        <dd class="mb-0">
                            <time datetime="{{ $application->desired_start_date->toDateString() }}">
                                {{ $application->desired_start_date->format('d.m.Y') }}
                            </time>
                        </dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Способ оплаты</dt>
                        <dd class="mb-0">{{ $application->paymentMethod?->name ?? 'Без оплаты' }}</dd>
                    </div>
                </dl>
                @if ($application->statusHistory->isNotEmpty())
                    <section class="mt-4 pt-3 border-top" aria-labelledby="history-{{ $application->id }}">
                        <h3 id="history-{{ $application->id }}">История статусов</h3>
                        <ol class="mb-0">
                            @foreach ($application->statusHistory as $change)
                                <li>
                                    {{ $change->status->name }}
                                    <time class="text-secondary ms-2" datetime="{{ $change->created_at->toIso8601String() }}">
                                        {{ $change->created_at->timezone('Europe/Moscow')->format('d.m.Y H:i') }}
                                    </time>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif
                @if ($application->review)
                    <section class="mt-4 pt-3 border-top" aria-labelledby="review-title-{{ $application->id }}">
                        <h3 id="review-title-{{ $application->id }}">Ваш отзыв</h3>
                        <p class="application-review mb-0">{{ $application->review->body }}</p>
                    </section>
                @elseif ($application->isCompleted())
                    @php
                        $reviewError = $errors->getBag('review-'.$application->id)->first('review');
                        $draft = $reviewError !== '' ? old('review') : null;
                    @endphp
                    <x-bf::form :route="['applications.reviews.store', $application->id]" class="mt-4 pt-3 border-top" vertical>
                        <x-bf::textarea :name="'review-'.$application->id" input:name="review" label="Оставить отзыв"
                                        :value="is_string($draft) ? $draft : ''" rows="3" maxlength="255" required
                                        :class="$reviewError !== '' ? 'is-invalid' : ''"
                                        :aria-invalid="$reviewError !== '' ? 'true' : null"
                                        :aria-describedby="$reviewError !== '' ? 'review-error-'.$application->id : null"
                                        :help="$reviewError === '' ? 'До 255 символов.' : false" group:class="mb-1" />
                        @if ($reviewError !== '')
                            <div class="invalid-feedback d-block" id="review-error-{{ $application->id }}">{{ $reviewError }}</div>
                        @endif
                        <x-bf::submit class="btn btn-primary mt-3">Отправить отзыв</x-bf::submit>
                    </x-bf::form>
                @endif
            </article>
        @empty
            <p class="page-card mb-0">Вы ещё не подавали заявки.</p>
        @endforelse
    </div>
@endsection
