<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\form;
use function Livewire\Volt\layout;
use function Livewire\Volt\title;

layout('layouts.guest');

title('Авторизация');

form(LoginForm::class);

$login = function () {
    $this->validate();

    $this->form->authenticate();

    Session::regenerate();

    $this->redirectIntended(default: route('main', absolute: false), navigate: true);
};

?>

<div>
    <h1 class="font-serif text-2xl text-[#473324] mb-1">
        Вход в админ-панель
    </h1>
    <p class="text-sm text-[#473324]/60 mb-6">
        Введите email и пароль для доступа к управлению каталогом.
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input wire:model="form.email" id="email" class="block" type="email" name="email" required autofocus autocomplete="username" placeholder="admin@example.com" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="'Пароль'" />

            <x-text-input wire:model="form.password" id="password" class="block"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-[#d6c2b0] text-[#c88a7b] shadow-sm focus:ring-[#c88a7b]" name="remember">
                <span class="ms-2 text-sm text-[#473324]/80">Запомнить меня</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6 gap-3">
            @if (Route::has('password.request'))
                <a class="text-sm text-[#7c5c46] hover:text-[#473324] underline underline-offset-4 transition" href="{{ route('password.request') }}" wire:navigate>
                    Забыли пароль?
                </a>
            @endif

            <x-primary-button wire:loading.attr="disabled" wire:target="login">
                <span wire:loading.remove wire:target="login">Войти</span>
                <span wire:loading wire:target="login">Вход...</span>
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-[#ead9ca] text-center">
        <a href="{{ route('main') }}" wire:navigate class="text-sm text-[#7c5c46] hover:text-[#473324] underline underline-offset-4 transition">
            ← Вернуться на главную
        </a>
    </div>
</div>
