<?php

use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate]
    public $login = '';

    #[Validate]
    public $name = '';

    #[Validate]
    public $phone = '';

    #[Validate]
    public $email = '';

    #[Locked]
    public string $passwordError = '';

    public function mount(): void
    {
        foreach (['login', 'name', 'phone', 'email'] as $field) {
            $value = old($field);
            $this->{$field} = is_string($value) ? $value : '';
        }

        if ($errors = session('errors')) {
            $this->setErrorBag($errors->getBag('default'));
            $this->passwordError = $errors->getBag('default')->first('password');
        }
    }

    protected function rules(): array
    {
        $rules = (new StoreUserRequest)->rules();
        unset($rules['password']);

        return $rules;
    }

    protected function validationAttributes(): array
    {
        return (new StoreUserRequest)->attributes();
    }

    public function checkPassword(mixed $value): void
    {
        // Validate the action argument without putting the password in the component snapshot.
        $validator = Validator::make(['password' => $value], ['password' => (new StoreUserRequest)->rules()['password']], [],
            $this->validationAttributes());

        $this->passwordError = $validator->errors()->first('password');
    }
};
?>

<div>
    <x-bf::form route="register.store" vertical>
        <x-bf::text name="login" label="Логин" autocomplete="username" minlength="6" maxlength="50"
                    help="Не менее 6 символов." required disable-errors wire:model.live.blur="login"
                    :class="$errors->has('login') ? 'is-invalid' : ''" />
        @error('login')<p class="text-danger small" id="login-error" role="alert">{{ $message }}</p>@enderror
        <x-bf::text name="name" label="ФИО" autocomplete="name" maxlength="50" required disable-errors
                    wire:model.live.blur="name" :class="$errors->has('name') ? 'is-invalid' : ''" />
        @error('name')<p class="text-danger small" id="name-error" role="alert">{{ $message }}</p>@enderror
        <x-bf::tel name="phone" label="Телефон" autocomplete="tel-national" maxlength="20"
                   pattern="8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}" help="Формат 8(XXX)XXX-XX-XX."
                   required disable-errors wire:model.live.blur="phone" :class="$errors->has('phone') ? 'is-invalid' : ''" />
        @error('phone')<p class="text-danger small" id="phone-error" role="alert">{{ $message }}</p>@enderror
        <x-bf::email name="email" label="Электронная почта" autocomplete="email" maxlength="254"
                     required disable-errors wire:model.live.blur="email" :class="$errors->has('email') ? 'is-invalid' : ''" />
        @error('email')<p class="text-danger small" id="email-error" role="alert">{{ $message }}</p>@enderror
        <x-bf::password name="password" label="Пароль" autocomplete="new-password" minlength="8"
                        help="Не менее 8 символов." required disable-errors wire:blur="checkPassword($event.target.value)"
                        :class="$passwordError !== '' ? 'is-invalid' : ''"
                        :aria-invalid="$passwordError !== '' ? 'true' : null"
                        :aria-describedby="$passwordError !== '' ? 'password-help password-error' : 'password-help'" />
        @if ($passwordError !== '')
            <p class="text-danger small" id="password-error" role="alert">{{ $passwordError }}</p>
        @endif
        <x-bf::submit class="btn btn-primary w-100 mt-2">Создать пользователя</x-bf::submit>
    </x-bf::form>
</div>
