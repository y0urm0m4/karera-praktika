<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class UserModel
{
    public function create(string $login, string $password, string $fullName, string $phone, string $email): bool
    {
        $statement = Database::getConnection()->prepare(
            'INSERT INTO public.users (login, password_hash, full_name, phone, email)
             VALUES (:login, :password_hash, :full_name, :phone, :email)
             ON CONFLICT (login) DO NOTHING'
        );
        $statement->execute([
            'login' => $login,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'full_name' => $fullName,
            'phone' => $phone,
            'email' => $email,
        ]);

        return $statement->rowCount() === 1;
    }

    public function findUserById(int $id): array|false
    {
        return $this->find(
            'SELECT u.id, u.login, u.full_name, u.phone, u.email, r.name AS role_name,
                    (r.name = \'admin\') AS is_admin
             FROM public.users u JOIN public.roles r ON r.id = u.role_id
             WHERE u.id = :value',
            $id
        );
    }

    public function findUserByEmail(string $email): array|false
    {
        return $this->find(
            'SELECT id FROM public.users WHERE lower(email) = lower(:value) ORDER BY id LIMIT 1',
            $email
        );
    }

    public function findUserByLogin(string $login): array|false
    {
        return $this->find(
            'SELECT u.id, u.full_name, u.password_hash, r.name AS role_name,
                    (r.name = \'admin\') AS is_admin
             FROM public.users u JOIN public.roles r ON r.id = u.role_id
             WHERE u.login = :value',
            $login
        );
    }

    private function find(string $sql, int|string $value): array|false
    {
        $statement = Database::getConnection()->prepare($sql);
        $statement->execute(['value' => $value]);
        return $statement->fetch();
    }
}
