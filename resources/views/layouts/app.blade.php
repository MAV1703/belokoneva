<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('images/bag.png') }}">

        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

        <!-- Social preview -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Анна Белоконева">
        <meta property="og:title" content="{{ $title ?? 'Анна Белоконева' }}">
        <meta property="og:description" content="Подарки ручной работы на любой повод — каталог изделий Анны Белоконевой">
        <meta property="og:image" content="{{ asset('images/hero1bg.jpeg') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title ?? 'Анна Белоконева' }}">
        <meta name="twitter:description" content="Подарки ручной работы на любой повод — каталог изделий Анны Белоконевой">
        <meta name="twitter:image" content="{{ asset('images/hero1bg.jpeg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=great-vibes&display=swap" rel="stylesheet" />
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#f6e8db] flex flex-col">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="flex-1 flex flex-col">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
