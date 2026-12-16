<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $path = ($validated['images'] ?? null)?->store('files', 'public');
        if ($path === false) {
            throw ValidationException::withMessages([
                'images' => 'Не удалось сохранить изображение. Попробуйте загрузить его ещё раз.',
            ]);
        }

        try {
            Contact::create([
                'fio' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'] ?? null,
                'text' => $validated['message'],
                'file_path' => $path,
            ]);
        } catch (Throwable $exception) {
            if ($path !== null) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return to_route('contacts.index')->with('success', 'Обращение отправлено.');
    }
}
