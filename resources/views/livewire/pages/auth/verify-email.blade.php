<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\layout;

layout('layouts.guest');

$sendVerification = function () {
    if (Auth::user()->hasVerifiedEmail()) {
        $this->redirectIntended(default: route('adminPanel', absolute: false), navigate: true);

        return;
    }

    Auth::user()->sendEmailVerificationNotification();

    Session::flash('status', 'verification-link-sent');
};

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: true);
};

?>

<div>
    <h1 class="font-serif text-2xl text-[#473324] mb-1">
        Подтверждение email
    </h1>
    <div class="mb-4 text-sm text-[#473324]/70">
        Спасибо за регистрацию! Подтвердите email, перейдя по ссылке в письме. Если письмо не пришло, отправим ещё раз.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-[#35522d]">
            Новая ссылка для подтверждения отправлена на ваш email.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <x-primary-button wire:click="sendVerification">
            Отправить письмо ещё раз
        </x-primary-button>

        <button wire:click="logout" type="submit" class="underline text-sm text-[#7c5c46] hover:text-[#473324] transition">
            Выйти
        </button>
    </div>
</div>
