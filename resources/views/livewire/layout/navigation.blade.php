<?php

use App\Livewire\Actions\Logout;

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: true);
};

?>

@php
    $isAdmin = auth()->user()?->status === 'admin';
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-30 bg-[#f0dfcf]/95 backdrop-blur-sm border-b border-[#e2cfbe]">
    <!-- Primary Navigation Menu -->
    <div class="w-full mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 sm:h-24">
            <!-- Логотип -->
            <a href="/" wire:navigate class="flex items-center gap-1.5 sm:gap-3 shrink-0 min-w-0">
				<img src="{{ asset('images/headerspring.png') }}" alt="Логотип" class="w-10 sm:w-20 h-auto object-contain scale-110 shrink-0">
				<div class="text-center min-w-0">
                    <p class="font-vibes text-[#473324] text-lg sm:text-4xl leading-none">
                        Анна Белоконева
                    </p>
                    <div class="flex items-center justify-center gap-2 mt-1">
                        <span class="h-[1px] w-4 bg-[#473324]/60"></span>
                        <p class="text-xs text-[#473324] tracking-wide">подарки ручной работы</p>
                        <span class="h-[1px] w-4 bg-[#473324]/60"></span>
                    </div>
                </div>
            </a>

            <!-- Центральное меню (Десктоп) -->
            <div class="hidden sm:flex items-center">
                <a href="{{ route('catalog') }}" wire:navigate class="px-5 py-1 text-base font-serif text-[#473324] hover:text-[#7a583e] transition">
                    Каталог
                </a>
                @if ($isAdmin)
                <span class="h-5 w-[1px] bg-[#c5b09d]"></span>
                <a href="{{ route('adminPanel') }}" class="px-5 py-1 text-base font-serif text-[#473324] hover:text-[#7a583e] transition">
                    Панель администратора
                </a>
                @else
                <span class="h-5 w-[1px] bg-[#c5b09d]"></span>
                <a href="{{ route('orders') }}" wire:navigate class="px-5 py-1 text-base font-serif text-[#473324] hover:text-[#7a583e] transition">
                    Мои заказы
                </a>
                @endif
            </div>

            <!-- Правая часть: Корзина + Профиль -->
            <div class="hidden sm:flex items-center gap-5">
                @if ($isAdmin)
                <button wire:click="logout" class="px-4 py-2 rounded-xl border border-[#d6c2b0] text-sm font-medium text-[#473324] bg-[#f7ece1] hover:bg-white/80 transition">
                    Выйти
                </button>
                @else

                <!-- Иконка корзины со счётчиком -->
                <a href="{{ route('basket') }}" wire:navigate class="relative inline-flex items-center p-2 text-[#473324] hover:text-[#7a583e] transition" aria-label="Корзина">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5" />
                        <circle cx="18" cy="20" r="1.5" />
                        <path d="M2.5 4h2.5l2.2 10.5a1.5 1.5 0 0 0 1.47 1.2h8.86a1.5 1.5 0 0 0 1.46-1.15L20.5 7.5H6" />
                    </svg>
                    <livewire:cart-badge />
                </a>

                @auth
                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48" content-classes="py-1.5 bg-[#fdf9f6] rounded-xl border border-[#e7d6c6] shadow-md">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-[#d6c2b0] text-sm leading-4 font-medium rounded-md text-[#473324] bg-[#f7ece1] hover:bg-white/80 focus:outline-none transition ease-in-out duration-150">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://w3.org" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <button wire:click="logout" class="block w-full px-4 py-2.5 text-start text-sm text-[#473324] hover:bg-[#f2e2d4] transition duration-150 ease-in-out">
                            Выйти
                        </button>
                    </x-slot>
                </x-dropdown>
                @endauth
                @endif
            </div>

            <!-- Hamburger (Мобильный) -->
            <div class="-me-2 flex items-center gap-1 sm:gap-2 sm:hidden">
                @unless ($isAdmin)
                <a href="{{ route('basket') }}" wire:navigate class="relative inline-flex items-center p-1.5 text-[#473324]" aria-label="Корзина">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5" />
                        <circle cx="18" cy="20" r="1.5" />
                        <path d="M2.5 4h2.5l2.2 10.5a1.5 1.5 0 0 0 1.47 1.2h8.86a1.5 1.5 0 0 0 1.46-1.15L20.5 7.5H6" />
                    </svg>
                    <livewire:cart-badge :compact="true" />
                </a>
                @endunless

                <button @click="open = ! open" class="inline-flex items-center justify-center p-1.5 rounded-md text-[#473324] hover:bg-[#e7d3c0] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[#e2cfbe]">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('catalog') }}" wire:navigate class="block ps-4 pe-4 py-2 text-base font-serif text-[#473324] hover:bg-[#e7d3c0]">
                Каталог
            </a>
            @if ($isAdmin)
            <a href="{{ route('adminPanel') }}" class="block ps-4 pe-4 py-2 text-base font-serif text-[#473324] hover:bg-[#e7d3c0]">
                Панель администратора
            </a>
            <button wire:click="logout" class="block w-full text-start ps-4 pe-4 py-2 text-base font-serif text-[#473324] hover:bg-[#e7d3c0]">
                Выйти
            </button>
            @else
            <a href="{{ route('orders') }}" wire:navigate class="block ps-4 pe-4 py-2 text-base font-serif text-[#473324] hover:bg-[#e7d3c0]">
                Мои заказы
            </a>
            @endif
        </div>
    </div>
</nav>
