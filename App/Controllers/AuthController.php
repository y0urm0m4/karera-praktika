<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;

final class AuthController
{
    public function showRegisterForm(): void
    {
        $this->showForm('register');
    }

    public function showLoginForm(): void
    {
        $this->showForm('login');
    }

    public function register(): never
    {
        $fields = [
            'login' => trim($this->input('login')),
            'full_name' => trim($this->input('full_name')),
            'phone' => trim($this->input('phone')),
            'email' => trim($this->input('email')),
        ];
        $password = $this->input('password');
        $this->checkToken('/register', $fields);

        if (in_array('', $fields, true) || trim($password) === '') {
            $this->fail('/register', 'Заполните все поля.', $fields);
        }

        $loginLength = mb_strlen($fields['login']);
        if ($loginLength < 3 || $loginLength > 50 || str_contains($fields['login'], "\0")) {
            $this->fail('/register', 'Логин должен содержать от 3 до 50 символов.', $fields);
        }
        if (mb_strlen($password) < 6 || strlen($password) > 72 || str_contains($password, "\0")) {
            $this->fail('/register', 'Пароль должен содержать не менее 6 символов и не более 72 байт.', $fields);
        }
        if (mb_strlen($fields['full_name']) > 150 || str_contains($fields['full_name'], "\0")) {
            $this->fail('/register', 'Проверьте ФИО. Допускается до 150 символов.', $fields);
        }
        $digits = preg_replace('/\D/', '', $fields['phone']);
        if (strlen($fields['phone']) > 30 || !preg_match('/^\+?[\d ()-]+$/D', $fields['phone'])
            || strlen($digits) < 10 || strlen($digits) > 15) {
            $this->fail('/register', 'Укажите телефон с 10–15 цифрами.', $fields);
        }
        if (strlen($fields['email']) > 254 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
            $this->fail('/register', 'Укажите корректный адрес электронной почты.', $fields);
        }

        $users = new UserModel();
        if ($users->findUserByLogin($fields['login'])) {
            $this->fail('/register', 'Этот логин уже занят.', $fields);
        }
        if ($users->findUserByEmail($fields['email'])) {
            $this->fail('/register', 'Пользователь с такой почтой уже существует.', $fields);
        }
        if (!$users->create($fields['login'], $password, $fields['full_name'], $fields['phone'], $fields['email'])) {
            $this->fail('/register', 'Этот логин уже занят.', $fields);
        }

        $_SESSION['flash']['/login'] = [
            'success' => 'Регистрация успешна. Теперь войдите в аккаунт.',
            'old' => ['login' => $fields['login']],
        ];
        $this->redirect('/login');
    }

    public function login(): never
    {
        $login = trim($this->input('login'));
        $password = $this->input('password');
        $old = ['login' => $login];
        $this->checkToken('/login', $old);

        if ($login === '' || $password === '') {
            $this->fail('/login', 'Введите логин и пароль.', $old);
        }

        $user = mb_strlen($login) <= 50 && !str_contains($login, "\0")
            ? (new UserModel())->findUserByLogin($login)
            : false;
        if (!$user || strlen($password) > 72 || str_contains($password, "\0")
            || !password_verify($password, $user['password_hash'])) {
            $this->fail('/login', 'Неверный логин или пароль.', $old);
        }

        session_regenerate_id(true);
        $_SESSION = [
            'user_id' => (int) $user['id'],
            'user_name' => $user['full_name'],
            'is_admin' => (bool) $user['is_admin'],
        ];
        $this->redirect(Auth::destination(Auth::user()));
    }

    public function logout(): never
    {
        $this->checkToken('/');
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'],
        ]);
        session_destroy();
        $this->redirect('/login');
    }

    private function showForm(string $view): void
    {
        $route = '/' . $view;
        $flash = $_SESSION['flash'][$route] ?? [];
        unset($_SESSION['flash'][$route]);
        $old = $flash['old'] ?? [];
        require __DIR__ . '/../Views/' . $view . '.php';
    }

    private function input(string $name): string
    {
        return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    }

    private function checkToken(string $route, array $old = []): void
    {
        if (!hash_equals($_SESSION['csrf_token'], $this->input('csrf_token'))) {
            $this->fail($route, 'Форма устарела. Попробуйте ещё раз.', $old);
        }
    }

    private function fail(string $route, string $message, array $old = []): never
    {
        $_SESSION['flash'][$route] = ['error' => $message, 'old' => $old];
        $this->redirect($route);
    }

    private function redirect(string $route): never
    {
        header('Location: ' . $route, true, 303);
        exit;
    }
}
