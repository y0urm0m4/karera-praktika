<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:100', 'not_regex:/\x00/'],
            'email' => ['bail', 'required', 'string', 'max:100', 'email'],
            'subject' => ['bail', 'nullable', 'string', 'max:200', 'not_regex:/\x00/'],
            'message' => ['bail', 'required', 'string', 'not_regex:/\x00/'],
            'images' => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'extensions:jpg,jpeg,png,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'ФИО',
            'email' => 'адрес электронной почты',
            'subject' => 'тема обращения',
            'message' => 'текст обращения',
            'images' => 'изображение',
        ];
    }
}
