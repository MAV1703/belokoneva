<div>
    <!-- Хлебные крошки -->
    <div class="flex items-center justify-between gap-4 mb-6">
        <nav class="flex items-center gap-2 text-sm text-[#473324]/60 flex-wrap min-w-0">
            <a href="{{ route('main') }}" wire:navigate class="hover:text-[#473324] transition">Главная</a>
            <span class="text-[#473324]/30">/</span>
            <a href="{{ route('catalog') }}" wire:navigate class="hover:text-[#473324] transition">Каталог</a>
            @if ($product->category)
                <span class="text-[#473324]/30">/</span>
                <a href="{{ route('catalog.category', $product->category->slug) }}" wire:navigate class="hover:text-[#473324] transition">
                    {{ $product->category->name }}
                </a>
            @endif
            <span class="text-[#473324]/30">/</span>
            <span class="text-[#473324] truncate">{{ $product->name }}</span>
        </nav>
        <img
            src="{{ asset('images/spring1.png') }}"
            alt=""
            loading="lazy"
            class="h-10 sm:h-14 w-auto object-contain shrink-0"
        >
    </div>

    <!-- Заголовок + кнопка «Назад» -->
    <div class="flex items-start justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="font-serif text-3xl sm:text-4xl text-[#473324]">{{ $product->name }}</h1>
                @if ($avgRating > 0)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#f2e2d4] text-[#473324] text-sm">
                        <svg class="w-4 h-4 text-[#c88a7b]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                        <span class="font-medium">{{ number_format($avgRating, 1, ',', ' ') }}</span>
                        <span class="text-[#473324]/50 text-xs">({{ $feedbacksCount }})</span>
                    </span>
                @endif
            </div>
            @if ($product->category)
                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs bg-[#f2e2d4] text-[#6d5341]">
                    {{ $product->category->name }}
                </span>
            @endif
        </div>
        <button
            type="button"
            onclick="window.history.back()"
            class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#e2cfbe] bg-[#fdf9f6] text-sm text-[#473324] shadow-xs hover:bg-[#f5ebe1] transition"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 19-7-7 7-7" />
                <path d="M19 12H5" />
            </svg>
            Назад
        </button>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">
        <!-- Левая колонка: фото, описание, цена, кнопки -->
        <div class="flex-1 lg:flex-[7] min-w-0 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col md:flex-row gap-5 sm:gap-6">
                <!-- Карусель фото -->
                <div class="md:w-[60%] shrink-0" x-data="{
                    idx: 0,
                    goTo(i) { const el = $refs.track.children[i]; if (el) $refs.track.scrollTo({ left: el.offsetLeft - ($refs.track.clientWidth - el.clientWidth) / 2, behavior: 'smooth' }); },
                    sync() { const t = $refs.track; let best = 0, bd = Infinity; Array.from(t.children).forEach((c, i) => { const d = Math.abs(c.offsetLeft - t.scrollLeft); if (d < bd) { bd = d; best = i; } }); this.idx = best; }
                }">
                    <div class="relative">
                        <div x-ref="track" x-on:scroll.throttle.100ms="sync" class="overflow-x-auto snap-x snap-mandatory flex gap-3 pb-1 scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                            @forelse ($pictures as $pic)
                                <div class="snap-start shrink-0 w-full aspect-[4/3] md:aspect-[4/5] rounded-xl overflow-hidden bg-[#efe2d5]">
                                    <img
                                        src="{{ asset('storage/' . $pic) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        class="w-full h-full object-contain"
                                    >
                                </div>
                            @empty
                                <div class="snap-start shrink-0 w-full aspect-[4/3] md:aspect-[4/5] rounded-xl bg-[#efe2d5] flex items-center justify-center text-[#9e8573]">
                                    <svg class="w-16 h-16 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                        <circle cx="9" cy="9" r="2" />
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                    </svg>
                                </div>
                            @endforelse
                        </div>

                        @if (count($pictures) > 1)
                            <button
                                type="button"
                                aria-label="Предыдущее фото"
                                @click="$refs.track.scrollBy({ left: -$refs.track.clientWidth - 12, behavior: 'smooth' })"
                                class="absolute left-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 flex items-center justify-center text-[#473324]/70 hover:text-[#473324] transition"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                aria-label="Следующее фото"
                                @click="$refs.track.scrollBy({ left: $refs.track.clientWidth + 12, behavior: 'smooth' })"
                                class="absolute right-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 flex items-center justify-center text-[#473324]/70 hover:text-[#473324] transition"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    @if (count($pictures) > 1)
                        <div class="flex justify-center gap-1.5 mt-3">
                            @foreach ($pictures as $i => $pic)
                                <button
                                    type="button"
                                    @click="goTo({{ $i }})"
                                    :class="idx === {{ $i }} ? 'bg-[#c88a7b] w-5' : 'bg-[#dbc9bb] w-2.5'"
                                    class="h-2.5 rounded-full transition-all"
                                    aria-label="Фото {{ $i + 1 }}"
                                ></button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Описание, цена, кнопки -->
                <div class="flex-1 min-w-0 flex flex-col">
                    @if ($product->description)
                        <p class="text-sm sm:text-base text-[#473324]/80 leading-relaxed whitespace-pre-line">
                            {{ $product->description }}
                        </p>
                    @endif

                    <div class="mt-auto pt-5">
                        <div class="pt-5 border-t border-[#ead9ca] flex flex-wrap items-center justify-between gap-4">
                <span class="font-serif text-2xl sm:text-3xl text-[#473324]">
                    {{ number_format($product->price, 0, ',', ' ') }} ₽
                </span>

                @if (! $isAdmin)
                    @if ($cartQuantity > 0)
                        <div class="inline-flex items-center gap-0.5 px-1 py-1 rounded-full bg-[#f2e2d4] text-[#473324]">
                            <button
                                type="button"
                                wire:click="changeQuantity(-1)"
                                aria-label="Уменьшить количество"
                                class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-[#e2cfbe] transition"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                    <path d="M5 12h14" />
                                </svg>
                            </button>
                            <span class="min-w-6 text-center text-sm font-semibold">{{ $cartQuantity }}</span>
                            <button
                                type="button"
                                wire:click="changeQuantity(1)"
                                aria-label="Увеличить количество"
                                class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-[#e2cfbe] transition"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                            </button>
                        </div>
                    @else
                        <button
                            type="button"
                            wire:click="addToCart"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#c88a7b] text-[#473324] text-sm font-medium hover:bg-[#b97868] transition shadow-2xs"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="20" r="1.5" />
                                <circle cx="18" cy="20" r="1.5" />
                                <path d="M2.5 4h2.5l2.2 10.5a1.5 1.5 0 0 0 1.47 1.2h8.86a1.5 1.5 0 0 0 1.46-1.15L20.5 7.5H6" />
                            </svg>
                            Добавить в корзину
                        </button>
                    @endif
                @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Правая колонка: отзывы -->
        <div class="flex-1 lg:flex-[5] min-w-0 space-y-6">
            <div class="bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-5 sm:p-6 shadow-xs">
                <h2 class="font-serif text-xl text-[#473324] mb-4">Отзывы</h2>

                @if ($feedbacks->isEmpty())
                    <p class="text-sm text-[#473324]/50">Пока нет отзывов. Будьте первым!</p>
                @else
                    <div class="space-y-4">
                        @foreach ($feedbacks as $feedback)
                            <div class="pb-4 border-b border-[#f0e3d7] last:border-0 last:pb-0">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-medium text-[#473324]">{{ $feedback->name }}</span>
                                        <span class="flex gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $feedback->rating ? 'text-[#c88a7b]' : 'text-[#e2cfbe]' }}" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                                </svg>
                                            @endfor
                                        </span>
                                    </div>
                                    @if ($isAdmin)
                                        <button
                                            type="button"
                                            wire:click="deleteReview({{ $feedback->id }})"
                                            wire:confirm="Удалить отзыв?"
                                            title="Удалить отзыв"
                                            class="w-7 h-7 flex items-center justify-center rounded-full text-[#b5473c] hover:bg-[#b5473c]/10 transition shrink-0"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                                <p class="mt-1.5 text-sm text-[#473324]/80 leading-relaxed">{{ $feedback->text }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Форма отзыва -->
            <div class="bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-5 sm:p-6 shadow-xs">
                <h2 class="font-serif text-xl text-[#473324] mb-4">Оставить отзыв</h2>

                <div class="mb-4">
                    <span class="block text-sm text-[#473324]/80 mb-1.5">Ваша оценка</span>
                    <div class="flex gap-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <button
                                type="button"
                                wire:click="$set('rating', {{ $i }})"
                                aria-label="Оценка {{ $i }}"
                                class="p-0.5 transition"
                            >
                                <svg class="w-6 h-6 {{ $i <= $rating ? 'text-[#c88a7b]' : 'text-[#e2cfbe]' }} hover:text-[#c88a7b] transition" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            </button>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="review-name" class="block text-sm text-[#473324]/80 mb-1.5">Ваше имя</label>
                        <input
                            id="review-name"
                            type="text"
                            wire:model="reviewerName"
                            placeholder="Имя"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        @error('reviewerName')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="review-text" class="block text-sm text-[#473324]/80 mb-1.5">Текст отзыва</label>
                        <textarea
                            id="review-text"
                            wire:model="reviewText"
                            rows="4"
                            placeholder="Расскажите о товаре..."
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b] resize-none"
                        ></textarea>
                        @error('reviewText')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @if (session()->has('review_message'))
                    <div class="mt-4 px-4 py-2.5 rounded-xl bg-[#e6efe3] border border-[#c3d9bc] text-sm text-[#35522d]">
                        {{ session('review_message') }}
                    </div>
                @endif

                <button
                    type="button"
                    wire:click="submitReview"
                    class="mt-5 w-full px-6 py-3 rounded-xl bg-[#c88a7b] text-[#473324] text-sm font-medium hover:bg-[#b97868] transition shadow-2xs"
                >
                    Добавить отзыв
                </button>
            </div>
        </div>
    </div>
</div>
