<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\ApplicationModel;
use App\Models\StatusModel;

final class AdminController
{
    public function index(): void
    {
        $user = Auth::requireRole(true);
        $applications = (new ApplicationModel())->findAll();
        $statuses = (new StatusModel())->all();
        $flash = $_SESSION['flash']['/admin'] ?? [];
        unset($_SESSION['flash']['/admin']);

        require __DIR__ . '/../Views/admin.php';
    }

    public function changeStatus(): never
    {
        Auth::requireRole(true);

        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $this->redirect('error', 'Форма устарела. Попробуйте ещё раз.');
        }

        $applicationId = filter_var($_POST['application_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $statusId = filter_var($_POST['status_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 32767],
        ]);

        if ($applicationId === false) {
            $this->redirect('error', 'Проверьте номер заявки.');
        }
        if ($statusId === false || !(new StatusModel())->exists($statusId)) {
            $this->redirect('error', 'Выберите статус из списка.');
        }

        $result = (new ApplicationModel())->updateStatus($applicationId, $statusId);
        match ($result) {
            'updated' => $this->redirect('success', 'Статус заявки изменён.'),
            'unchanged' => $this->redirect('error', 'У заявки уже выбран этот статус.'),
            'reviewed' => $this->redirect('error', 'Статус нельзя изменить: по заявке уже оставлен отзыв.'),
            'missing' => $this->redirect('error', 'Заявка не найдена.'),
        };
    }

    private function redirect(string $kind, string $message): never
    {
        $_SESSION['flash']['/admin'] = [$kind => $message];
        header('Location: /admin', true, 303);
        exit;
    }
}
