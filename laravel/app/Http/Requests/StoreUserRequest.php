<?php

namespace App\Http\Requests;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['bail', 'required', 'string', 'min:6', 'max:50', 'not_regex:/\x00/', 'unique:users,login'],
            'password' => [
                'bail', 'required', 'string', 'min:8', 'not_regex:/\x00/',
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('forms.password_bytes')->translate(['max' => 72]);
                    }
                },
            ],
            'name' => ['bail', 'required', 'string', 'max:50', 'not_regex:/\x00/'],
            'phone' => ['bail', 'required', 'string', 'max:20', 'regex:/\A8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}\z/'],
            'email' => [
                'bail', 'required', 'string', 'max:254', 'email',
                function (string $attribute, string $value, Closure $fail): void {
                    if (User::withTrashed()->whereRaw('lower(email) = lower(?)', [$value])->exists()) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'login' => 'логин',
            'password' => 'пароль',
            'name' => 'ФИО',
            'phone' => 'номер телефона',
            'email' => 'адрес электронной почты',
        ];
    }
}
