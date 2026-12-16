<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class StatusModel
{
    public function all(): array
    {
        return Database::getConnection()->query(
            "SELECT id, name FROM public.application_statuses WHERE name <> 'Новая' ORDER BY id"
        )->fetchAll();
    }

    public function exists(int $id): bool
    {
        $query = Database::getConnection()->prepare(
            "SELECT 1 FROM public.application_statuses WHERE id = :id AND name <> 'Новая'"
        );
        $query->execute(['id' => $id]);

        return (bool) $query->fetchColumn();
    }
}
