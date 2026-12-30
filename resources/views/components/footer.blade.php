<footer class="relative w-full mt-auto bg-[#e8d5c4] border-t border-[#d8c3b0] text-[#473324] overflow-hidden">
    <!-- Насыщенная фоновая картинка слева + размытие только правого края -->
    <div class="hidden sm:block absolute inset-y-0 left-0 h-full pointer-events-none select-none">
        <img
            src="{{ asset('images/footerbg.jpeg') }}"
            alt=""
            loading="lazy"
            class="h-full w-auto max-w-none object-contain"
        >
        <!-- Мягкий переход только на самом правом краю картинки (шириной 80px) -->
        <div class="absolute inset-y-0 right-0 w-20 bg-gradient-to-l from-[#e8d5c4] via-[#e8d5c4]/70 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-10 lg:px-14 py-5 sm:py-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-4 items-center">

            <!-- 1-й блок: Информация -->
            <div class="md:col-span-4 space-y-1.5">
                <h3 class="font-serif text-base font-medium text-[#473324]">
                    Информация
                </h3>
                <ul class="space-y-1 text-xs sm:text-sm text-[#473324]">
                    <li>
                        <a href="{{ route('offer') }}" wire:navigate class="hover:text-[#9c6354] hover:underline underline-offset-4 transition">
                            Договор оферты
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('privacy') }}" wire:navigate class="hover:text-[#9c6354] hover:underline underline-offset-4 transition">
                            Политика конфиденциальности
                        </a>
                    </li>
                </ul>
            </div>

            <!-- 2-й блок: Контакты -->
            <div class="md:col-span-5 md:border-x md:border-[#c9b4a1]/70 md:px-6 space-y-1.5">
                <h3 class="font-serif text-base font-medium text-[#473324]">
                    Контакты
                </h3>

                <div class="flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm text-[#473324]">
                    <div class="space-y-1">
                        <!-- Телефон -->
                        <a href="tel:+79991234567" class="flex items-center gap-2 hover:text-[#9c6354] transition">
                            <svg class="w-4 h-4 shrink-0 text-[#7c5c46]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <span>+7 (927) 697-50-60</span>
                        </a>

                        <!-- Email -->
                        <a href="mailto:info@example.ru" class="flex items-center gap-2 hover:text-[#9c6354] transition">
                            <svg class="w-4 h-4 shrink-0 text-[#7c5c46]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <span>viktalexa@yandex.ru</span>
                        </a>
                    </div>

                    <!-- VK, MAX, Telegram -->
                    <div class="flex items-center gap-2">
                        <a href="https://vk.ru/anna_milo" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте" title="ВКонтакте"
                           class="w-8 h-8 rounded-full border border-[#c9b4a1] bg-[#f7ece1]/90 flex items-center justify-center text-[#473324] hover:bg-[#c88a7b] hover:border-[#c88a7b] hover:text-white transition">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M13.162 18.994c.609 0 .858-.406.851-.915-.031-1.917.714-2.949 2.059-1.604 1.488 1.488 1.796 2.519 3.603 2.519h3.2c.808 0 1.126-.26 1.126-.668 0-.863-1.421-2.386-2.625-3.504-1.686-1.565-1.765-1.602-.313-3.486 1.801-2.339 4.157-5.336 2.073-5.336h-3.981c-.772 0-.828.435-1.103 1.083-.995 2.347-2.886 5.387-3.604 4.922-.751-.485-.407-2.406-.35-5.261.015-.754.011-1.271-1.141-1.539-.629-.145-1.241-.205-1.809-.205-2.273 0-3.841.953-2.95 1.119 1.571.293 1.42 3.692 1.054 5.16-.638 2.556-3.036-2.024-4.035-4.305-.241-.548-.315-.974-1.175-.974h-3.255c-.492 0-.787.16-.787.516 0 .602 2.96 6.72 5.786 9.77 2.756 2.975 5.48 2.708 7.376 2.708z"/>
                            </svg>
                        </a>

                        <a href="https://web.max.ru/187144271" target="_blank" rel="noopener noreferrer" aria-label="MAX" title="MAX"
                           class="w-8 h-8 rounded-full border border-[#c9b4a1] bg-[#f7ece1]/90 flex items-center justify-center text-[#473324] hover:bg-[#c88a7b] hover:border-[#c88a7b] hover:text-white transition">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.03 2 11c0 2.76 1.38 5.23 3.55 6.88-.18 1.44-.76 2.73-1.46 3.56-.21.25-.03.63.3.58 1.82-.28 3.65-1.01 4.92-1.85.86.21 1.76.33 2.69.33 5.52 0 10-4.03 10-9S17.52 2 12 2zm4.25 12.25h-1.6v-3.5l-2.1 2.65h-1.1L9.35 10.75v3.5h-1.6v-6.5h1.55L12 11.1l2.7-3.35h1.55v6.5z"/>
                            </svg>
                        </a>

                        <a href="https://t.me/an4ik1708" target="_blank" rel="noopener noreferrer" aria-label="Telegram" title="Telegram"
                           class="w-8 h-8 rounded-full border border-[#c9b4a1] bg-[#f7ece1]/90 flex items-center justify-center text-[#473324] hover:bg-[#c88a7b] hover:border-[#c88a7b] hover:text-white transition">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3-й блок: Разработка -->
            <div class="md:col-span-3 flex justify-center md:justify-end">
                <a
                    href="https://milova.website"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#f7ece1]/95 border border-[#c88a7b]/70 text-sm text-[#473324] shadow-2xs hover:bg-[#c88a7b] hover:border-[#c88a7b] hover:text-white transition"
                >
                    <span class="text-[#473324]/80 group-hover:text-white/90 transition-colors duration-150">Сайт разработан:</span>
                    <span class="font-serif font-semibold tracking-wide underline decoration-[#c88a7b] group-hover:decoration-white underline-offset-4 transition-colors duration-150">
                        milova.website
                    </span>
                </a>
            </div>

        </div>
    </div>
</footer>
