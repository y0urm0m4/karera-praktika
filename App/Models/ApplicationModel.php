<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ApplicationModel
{
    public function create(int $userId, string $program, string $date, ?int $paymentId): void
    {
        $statement = Database::getConnection()->prepare(
            'INSERT INTO public.applications
                (user_id, program_name, desired_start_date, payment_method_id)
             VALUES (:user_id, :program_name, :desired_start_date, :payment_method_id)'
        );
        $statement->execute([
            'user_id' => $userId,
            'program_name' => $program,
            'desired_start_date' => $date,
            'payment_method_id' => $paymentId,
        ]);
    }

    public function findByUserId(int $userId): array
    {
        $statement = Database::getConnection()->prepare(
            'SELECT a.id, a.program_name, a.desired_start_date, a.created_at,
                    s.name AS status, pm.name AS payment_method, r.body AS review
             FROM public.applications a
             JOIN public.application_statuses s ON s.id = a.status_id
             LEFT JOIN public.payment_methods pm ON pm.id = a.payment_method_id
             LEFT JOIN public.reviews r ON r.application_id = a.id
             WHERE a.user_id = :user_id
             ORDER BY a.created_at DESC, a.id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function findAll(): array
    {
        return Database::getConnection()->query(
            'SELECT a.id, a.program_name, a.desired_start_date, a.created_at, a.status_id,
                    u.full_name, u.login, u.phone, u.email, s.name AS status,
                    pm.name AS payment_method, r.id AS review_id
             FROM public.applications a
             JOIN public.users u ON u.id = a.user_id
             JOIN public.application_statuses s ON s.id = a.status_id
             LEFT JOIN public.payment_methods pm ON pm.id = a.payment_method_id
             LEFT JOIN public.reviews r ON r.application_id = a.id
             ORDER BY a.created_at DESC, a.id DESC'
        )->fetchAll();
    }

    public function updateStatus(int $applicationId, int $statusId): string
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $query = $pdo->prepare(
                'SELECT status_id FROM public.applications WHERE id = :id FOR UPDATE'
            );
            $query->execute(['id' => $applicationId]);
            $current = $query->fetchColumn();

            if ($current === false) {
                $pdo->commit();
                return 'missing';
            }
            if ((int) $current === $statusId) {
                $pdo->commit();
                return 'unchanged';
            }

            $update = $pdo->prepare(
                'UPDATE public.applications AS a
                 SET status_id = :status
                 WHERE a.id = :id AND NOT EXISTS (
                     SELECT 1 FROM public.reviews r WHERE r.application_id = a.id
                 )'
            );
            $update->execute(['status' => $statusId, 'id' => $applicationId]);
            $changed = $update->rowCount() === 1;
            $pdo->commit();

            return $changed ? 'updated' : 'reviewed';
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }
}
