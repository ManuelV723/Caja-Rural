<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class LoginForm extends Component
{
    public string $username = '';

    public string $password = '';

    public bool $remember = false;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute('dashboard');
        }
    }

    public function login(): void
    {
        $credentials = $this->validate([
            'username' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Ingresa tu usuario.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        if (! Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $this->remember)) {
            throw ValidationException::withMessages([
                'username' => 'El usuario o la contraseña no son correctos.',
            ]);
        }

        request()->session()->regenerate();

        $this->redirectIntended(default: route('dashboard'));
    }

    public function render()
    {
        return view('livewire.login-form')->layout('components.layouts.app', ['title' => 'Acceso seguro']);
    }
}
