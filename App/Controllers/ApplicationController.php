<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\ApplicationModel;
use App\Models\PaymentMethodModel;
use App\Models\ReviewModel;
use DateTimeImmutable;
use DateTimeZone;

final class ApplicationController
{
    public function index(): void
    {
        $user = Auth::requireLogin();
        $applications = (new ApplicationModel())->findByUserId((int) $user['id']);
        $flash = $this->takeFlash('/applications');
        require __DIR__ . '/../Views/applications.php';
    }

    public function createForm(): void
    {
        Auth::requireLogin();
        $paymentMethods = (new PaymentMethodModel())->all();
        $today = $this->today();
        $flash = $this->takeFlash('/applications/create');
        $old = $flash['old'] ?? [];
        require __DIR__ . '/../Views/application-create.php';
    }

    public function store(): never
    {
        $user = Auth::requireLogin();
        $path = '/applications/create';
        $fields = [
            'program_name' => trim($this->input('program_name')),
            'desired_start_date' => $this->input('desired_start_date'),
            'payment_method_id' => $this->input('payment_method_id'),
        ];
        $this->checkToken($path, $fields);

        $program = $fields['program_name'];
        if ($program === '' || mb_strlen($program) > 200 || str_contains($program, "\0")) {
            $this->message($path, 'error', 'Введите название программы длиной до 200 символов.', $fields);
        }

        $today = $this->today();
        $dateInput = $fields['desired_start_date'];
        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $dateInput)
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $dateInput, $today->getTimezone())
            : false;
        if (!$date || $date->format('Y-m-d') !== $dateInput || $date < $today) {
            $this->message($path, 'error', 'Укажите дату начала не раньше сегодняшнего дня.', $fields);
        }

        $paymentId = null;
        if ($fields['payment_method_id'] !== '') {
            $paymentId = filter_var($fields['payment_method_id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 32767],
            ]);
            if ($paymentId === false || !(new PaymentMethodModel())->exists($paymentId)) {
                $this->message($path, 'error', 'Выберите способ оплаты из списка.', $fields);
            }
        }

        (new ApplicationModel())->create((int) $user['id'], $program, $dateInput, $paymentId);
        $this->message('/applications', 'success', 'Заявка отправлена.');
    }

    public function storeReview(): never
    {
        $user = Auth::requireLogin();
        $path = '/applications';
        $this->checkToken($path);

        $id = filter_var($this->input('application_id'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $body = trim($this->input('body'));
        if ($body === '' || mb_strlen($body) > 1000 || str_contains($body, "\0")) {
            $this->message($path, 'error', 'Введите отзыв длиной до 1000 символов.');
        }

        if ($id === false || !(new ReviewModel())->create($id, (int) $user['id'], $body)) {
            $this->message($path, 'error', 'Отзыв можно оставить один раз после завершения своей заявки.');
        }

        $this->message($path, 'success', 'Отзыв сохранён.');
    }

    private function today(): DateTimeImmutable
    {
        return new DateTimeImmutable('today', new DateTimeZone('Europe/Moscow'));
    }

    private function input(string $name): string
    {
        return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    }

    private function checkToken(string $path, array $old = []): void
    {
        if (!hash_equals($_SESSION['csrf_token'], $this->input('csrf_token'))) {
            $this->message($path, 'error', 'Форма устарела. Попробуйте ещё раз.', $old);
        }
    }

    private function takeFlash(string $path): array
    {
        $flash = $_SESSION['flash'][$path] ?? [];
        unset($_SESSION['flash'][$path]);

        return $flash;
    }

    private function message(string $path, string $kind, string $text, array $old = []): never
    {
        $_SESSION['flash'][$path] = [$kind => $text, 'old' => $old];
        header('Location: ' . $path, true, 303);
        exit;
    }
}
