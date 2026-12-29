<x-app-layout>
    <x-slot:title>
        {{ $title ?? 'Управление каталогом — Анна Белоконева' }}
    </x-slot:title>

    <div class="min-h-screen bg-[#f5ebe1] text-[#473324]">
        <div class="flex flex-col lg:flex-row">
            <!-- Левое боковое меню -->
            <aside class="w-full lg:w-60 shrink-0 bg-[#f0dfcf]/70 border-b lg:border-b-0 lg:border-r border-[#e4d2c1] px-4 py-6 lg:sticky lg:top-0 lg:max-h-screen lg:overflow-y-auto">
                <nav class="flex lg:flex-col gap-2 overflow-x-auto">
                    <!-- На главную -->
                    <a href="{{ route('main') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#473324]/80 hover:bg-[#f7ece1]/70 hover:text-[#473324] transition shrink-0">
                        <svg class="w-5 h-5 text-[#8c7361]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                        <span>На главную</span>
                    </a>

                    <!-- Товары -->
                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#f7ece1] border border-[#e2cfbe] text-[#473324] font-medium shadow-2xs shrink-0">
                        <svg class="w-5 h-5 text-[#c88a7b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                        <span>Товары</span>
                    </a>

                    <!-- Заказы -->
                    <a href="{{ route('admin.orders') }}" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#473324]/80 hover:bg-[#f7ece1]/70 hover:text-[#473324] transition shrink-0">
                        <svg class="w-5 h-5 text-[#8c7361]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                            <path d="M9 12h6" />
                            <path d="M9 16h6" />
                        </svg>
                        <span>Заказы</span>
                    </a>

                    <!-- Выйти -->
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:mt-4">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-[#473324]/80 hover:bg-[#f7ece1]/70 hover:text-[#473324] transition text-left">
                            <svg class="w-5 h-5 text-[#8c7361]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            <span>Выйти</span>
                        </button>
                    </form>
                </nav>
            </aside>

            <!-- Основная рабочая область -->
            <main class="flex-1 min-w-0 px-4 sm:px-8 lg:px-10 py-8 space-y-8">
                <h1 class="font-serif text-3xl sm:text-4xl text-[#473324]">
                    Управление каталогом
                </h1>

                <!-- Заглушка под Livewire-компонент управления категориями -->
                <livewire:category-manage />

                <!-- Заглушка под Livewire-компонент управления товарами -->
                <livewire:product-manage />
            </main>
        </div>
    </div>
	<x-footer />
</x-app-layout>
