<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    private const LOCAL_TIMEZONE = 'Europe/Moscow';

    public function index(): View
    {
        $applications = Auth::user()->applications()
            ->with(['status', 'paymentMethod', 'review', 'statusHistory.status'])
            ->latest('id')
            ->get();

        return view('applications.index', ['applications' => $applications]);
    }

    public function create(): View
    {
        return view('applications.create', [
            'paymentMethods' => PaymentMethod::query()->orderBy('id')->pluck('name', 'id')->all(),
            'minDate' => today(self::LOCAL_TIMEZONE)->toDateString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $minDate = today(self::LOCAL_TIMEZONE)->toDateString();
        $validated = $request->validate([
            'program_name' => ['bail', 'required', 'string', 'max:200', 'not_regex:/\x00/'],
            'desired_start_date' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:'.$minDate],
            'payment_method_id' => ['bail', 'nullable', 'integer', 'between:-32768,32767', 'exists:payment_methods,id'],
        ], [
            'program_name.required' => 'Укажите название стажировки или программы.',
            'program_name.string' => 'Введите название текстом.',
            'program_name.max' => 'Название не может быть длиннее 200 символов.',
            'program_name.not_regex' => 'В названии есть недопустимый символ.',
            'desired_start_date.required' => 'Выберите желаемую дату начала.',
            'desired_start_date.date_format' => 'Укажите дату в правильном формате.',
            'desired_start_date.after_or_equal' => 'Дата начала не может быть раньше сегодняшнего дня.',
            'payment_method_id.integer' => 'Выберите способ оплаты из списка.',
            'payment_method_id.between' => 'Выберите способ оплаты из списка.',
            'payment_method_id.exists' => 'Такого способа оплаты нет в списке.',
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->getKey());
            $user->applications()->create($validated);
        });

        return to_route('applications.index')->with('success', 'Заявка отправлена на рассмотрение.');
    }

    public function storeReview(Request $request, string $id): RedirectResponse
    {
        $key = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_if($key === false, 404);

        DB::transaction(function () use ($request, $key): void {
            $application = $request->user()->applications()->lockForUpdate()->findOrFail($key);
            abort_unless($application->isCompleted(), 403, 'Отзыв можно оставить после завершения программы.');
            abort_if($application->review()->exists(), 409, 'Отзыв уже оставлен.');

            $validated = $request->validateWithBag('review-'.$application->id, [
                'review' => ['bail', 'required', 'string', 'max:255', 'not_regex:/\x00/'],
            ], [
                'review.required' => 'Напишите отзыв.',
                'review.string' => 'Введите отзыв текстом.',
                'review.max' => 'Отзыв не может быть длиннее 255 символов.',
                'review.not_regex' => 'В отзыве есть недопустимый символ.',
            ]);

            $application->review()->create(['body' => $validated['review']]);
        });

        return to_route('applications.index')->with('success', 'Отзыв сохранён.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $key = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        abort_if($key === false, 404);

        $validated = $request->validateWithBag('application-'.$key, [
            'status' => ['bail', 'required', 'integer', 'between:-32768,32767', 'exists:application_statuses,id'],
        ], [
            'status.required' => 'Выберите статус.',
            'status.integer' => 'Выберите статус из списка.',
            'status.between' => 'Выберите статус из списка.',
            'status.exists' => 'Такого статуса нет в списке.',
        ]);

        DB::transaction(function () use ($key, $validated): void {
            $application = Application::query()->lockForUpdate()->findOrFail($key);
            $application->status_id = $validated['status'];

            if ($application->isDirty('status_id')) {
                $application->save();
                $application->statusHistory()->create(['status_id' => $validated['status']]);
            }
        });

        return to_route('admin.index')->with('success', 'Статус заявки обновлён.');
    }
}
