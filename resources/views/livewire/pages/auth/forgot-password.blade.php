<?php

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state(['email' => '']);

rules(['email' => ['required', 'string', 'email']]);

$sendPasswordResetLink = function () {
    $this->validate();

    // We will send the password reset link to this user. Once we have attempted
    // to send the link, we will examine the response then see the message we
    // need to show to the user. Finally, we'll send out a proper response.
    $status = Password::sendResetLink(
        $this->only('email')
    );

    if ($status != Password::RESET_LINK_SENT) {
        $this->addError('email', __($status));

        return;
    }

    $this->reset('email');

    Session::flash('status', __($status));
};

?>

<div>
    <h1 class="font-serif text-2xl text-[#473324] mb-1">
        Восстановление пароля
    </h1>
    <div class="mb-4 text-sm text-[#473324]/70">
        Забыли пароль? Не проблема. Укажите email администратора, и мы отправим ссылку для сброса пароля.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input wire:model="email" id="email" class="block" type="email" name="email" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6 gap-3">
            <a class="text-sm text-[#7c5c46] hover:text-[#473324] underline underline-offset-4 transition" href="{{ route('login') }}" wire:navigate>
                ← Назад к входу
            </a>
            <x-primary-button>
                Отправить ссылку
            </x-primary-button>
        </div>
    </form>
</div>
