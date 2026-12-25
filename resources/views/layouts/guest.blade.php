<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('images/bag.png') }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#473324] antialiased">
        <div
            class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-10 bg-cover bg-center"
            style="background-image: url('{{ asset('images/authbg.jpeg') }}');"
        >
            <div class="mb-6">
                <a href="{{ route('main') }}" wire:navigate class="flex flex-col items-center gap-1">
                    <img src="{{ asset('images/headerspring.png') }}" alt="Анна Белоконева" class="w-14 h-auto object-contain">
                    <span class="font-vibes text-2xl text-[#473324]">Анна Белоконева</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 sm:px-8 py-7 bg-[#fdf9f6]/95 backdrop-blur-sm border border-[#dbc9bb] rounded-2xl shadow-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
