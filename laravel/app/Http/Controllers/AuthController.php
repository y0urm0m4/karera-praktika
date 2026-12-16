<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['bail', 'required', 'string', 'max:50', 'not_regex:/\x00/'],
            'password' => ['bail', 'required', 'string', 'not_regex:/\x00/'],
        ], [
            'login.required' => 'Введите логин.',
            'password.required' => 'Введите пароль.',
            'string' => 'Введите текст.',
            'max' => 'Логин не может быть длиннее 50 символов.',
            'not_regex' => 'В поле есть недопустимый символ.',
        ]);

        if (! Auth::attempt($credentials)) {
            return to_route('login')
                ->withErrors(['login' => 'Неверный логин или пароль.'])
                ->withInput($request->only('login'));
        }

        $request->session()->regenerate();

        return to_route('home')->with('success', 'Вы вошли в систему.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($request, $validated): void {
                // Older databases have no unique email index. Serialize registrations with the same address.
                DB::selectOne(
                    "SELECT pg_advisory_xact_lock(hashtextextended('karera.registration:' || lower(?), 0))",
                    [$validated['email']],
                );

                if (User::query()->whereRaw('lower(email) = lower(?)', [$validated['email']])->exists()) {
                    throw ValidationException::withMessages([
                        'email' => __('validation.unique', ['attribute' => $request->attributes()['email']]),
                    ]);
                }

                User::create([
                    'login' => $validated['login'],
                    'password_hash' => $validated['password'],
                    'full_name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                ]);
            });
        } catch (UniqueConstraintViolationException $exception) {
            if (! User::query()->where('login', $validated['login'])->exists()) {
                throw $exception;
            }

            throw ValidationException::withMessages(['login' => __('validation.unique', ['attribute' => $request->attributes()['login']])]);
        }

        return to_route('login')->with('success', 'Вы успешно зарегистрировались. Войдите в систему.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('success', 'Вы вышли из аккаунта.');
    }
}
