<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class PaymentMethodModel
{
    public function all(): array
    {
        return Database::getConnection()
            ->query('SELECT id, name FROM public.payment_methods ORDER BY id')
            ->fetchAll();
    }

    public function exists(int $id): bool
    {
        $statement = Database::getConnection()->prepare(
            'SELECT 1 FROM public.payment_methods WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return (bool) $statement->fetchColumn();
    }
}
