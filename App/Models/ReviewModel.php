<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ReviewModel
{
    public function create(int $applicationId, int $userId, string $body): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $lock = $pdo->prepare(
                'SELECT id FROM public.applications WHERE id = :id AND user_id = :user_id FOR UPDATE'
            );
            $lock->execute(['id' => $applicationId, 'user_id' => $userId]);
            if ($lock->fetchColumn() === false) {
                $pdo->commit();
                return false;
            }

            $statement = $pdo->prepare(
                'INSERT INTO public.reviews (application_id, body)
                 SELECT a.id, :body
                 FROM public.applications a
                 JOIN public.application_statuses s ON s.id = a.status_id
                 WHERE a.id = :application_id AND a.user_id = :user_id
                   AND s.name = :status
                 ON CONFLICT (application_id) DO NOTHING'
            );
            $statement->execute([
                'application_id' => $applicationId,
                'user_id' => $userId,
                'body' => $body,
                'status' => 'Завершена',
            ]);

            $created = $statement->rowCount() === 1;
            $pdo->commit();

            return $created;
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }
}
