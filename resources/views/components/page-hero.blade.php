@props([
    'title',
    'subtitle' => null,
    'back' => false,
])

<section
    class="relative w-full min-h-[280px] sm:min-h-[340px] bg-cover bg-center bg-no-repeat flex items-center"
    style="background-image: url('{{ asset('images/jurhero.jpeg') }}');"
>
    <div class="relative z-10 max-w-7xl mx-auto w-full px-6 sm:px-10 lg:px-14 py-12">
        @if ($back)
            <button
                type="button"
                onclick="window.history.back()"
                class="mb-5 inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#e2cfbe] bg-[#fdf9f6]/90 text-sm text-[#473324] shadow-xs hover:bg-[#f5ebe1] transition"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
                Назад
            </button>
        @endif
        <h1 class="font-serif text-3xl sm:text-5xl text-[#473324]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 font-vibes italic text-2xl sm:text-3xl text-[#473324]/80">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
