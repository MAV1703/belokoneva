<section
    x-data="{
        idx: 0,
        scrollBy(dir) { const c = $refs.track.children[0]; $refs.track.scrollBy({ left: dir * (c ? c.offsetWidth + 16 : 300), behavior: 'smooth' }); },
        goTo(i) { const el = $refs.track.children[i]; if (el) $refs.track.scrollTo({ left: el.offsetLeft - ($refs.track.clientWidth - el.clientWidth) / 2, behavior: 'smooth' }); },
        sync() { const t = $refs.track; let best = 0, bd = Infinity; Array.from(t.children).forEach((c, i) => { const d = Math.abs(c.offsetLeft - t.scrollLeft); if (d < bd) { bd = d; best = i; } }); this.idx = best; }
    }"
    class="bg-[#e6d1be] pt-2 sm:pt-4 pb-10 sm:pb-14"
>
    <div class="w-full px-3 sm:px-5">
        <div class="relative">
            @if ($products->isEmpty())
                <div class="py-12 text-center text-sm text-[#473324]/50 border border-dashed border-[#dbc9bb] rounded-2xl">
                    Популярных товаров пока нет.
                </div>
            @else
                <div
                    x-ref="track"
                    x-on:scroll.throttle.100ms="sync"
                    class="flex gap-4 sm:gap-5 overflow-x-auto snap-x snap-mandatory pb-2 [justify-content:safe_center] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                >
                    @foreach ($products as $product)
                        @php $firstPic = $product->pictures[0] ?? null; @endphp
                        <div wire:key="popular-{{ $product->id }}" class="snap-start shrink-0 w-[80%] sm:w-52">
                            <div
                                wire:click="openProduct({{ $product->id }})"
                                class="p-2 rounded-2xl bg-[#d8bda6] border border-[#dbc9bb] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition cursor-pointer"
                            >
                                <div class="relative">
                                    <div class="aspect-square rounded-xl overflow-hidden bg-[#efe2d5]">
                                        @if ($firstPic)
                                            <img
                                                src="{{ asset('storage/' . $firstPic) }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
                                                class="w-full h-full object-contain"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-[#9e8573]">
                                                <svg class="w-8 h-8 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    @if ($isAdmin)
                                    <div wire:click.stop="noop" class="absolute -bottom-3.5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            wire:click.stop="editProduct({{ $product->id }})"
                                            title="Редактировать"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#c88a7b] text-[#473324] shadow-md hover:bg-[#b97868] transition"
                                        >
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                <path d="m15 5 4 4" />
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            wire:click.stop="confirmDeleteProduct({{ $product->id }})"
                                            title="Удалить"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#b5473c] text-white shadow-md hover:bg-[#9c3a30] transition"
                                        >
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                        </button>
                                    </div>
                                    @else
                                        @php $cartQty = $cartQuantities[$product->id] ?? 0; @endphp
                                        @if ($cartQty > 0)
                                        <div wire:click.stop="noop" class="absolute -bottom-3.5 left-1/2 -translate-x-1/2 z-30 inline-flex items-center gap-0.5 px-1 py-1 rounded-full bg-[#c88a7b] text-[#473324] shadow-md">
                                            <button
                                                type="button"
                                                wire:click.stop="changeQuantity({{ $product->id }}, -1)"
                                                aria-label="Уменьшить количество"
                                                class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-[#b97868] transition"
                                            >
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                                    <path d="M5 12h14" />
                                                </svg>
                                            </button>
                                            <span class="min-w-5 text-center text-xs font-semibold">{{ $cartQty }}</span>
                                            <button
                                                type="button"
                                                wire:click.stop="changeQuantity({{ $product->id }}, 1)"
                                                aria-label="Увеличить количество"
                                                class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-[#b97868] transition"
                                            >
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                                    <path d="M12 5v14M5 12h14" />
                                                </svg>
                                            </button>
                                        </div>
                                        @else
                                        <button
                                            type="button"
                                            wire:click.stop="addToCart({{ $product->id }})"
                                            class="absolute -bottom-3.5 left-1/2 -translate-x-1/2 z-30 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#c88a7b] text-[#473324] text-xs font-medium shadow-md hover:bg-[#b97868] transition whitespace-nowrap"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="9" cy="20" r="1.5" />
                                                <circle cx="18" cy="20" r="1.5" />
                                                <path d="M2.5 4h2.5l2.2 10.5a1.5 1.5 0 0 0 1.47 1.2h8.86a1.5 1.5 0 0 0 1.46-1.15L20.5 7.5H6" />
                                            </svg>
                                            <span>в корзину</span>
                                        </button>
                                        @endif
                                    @endif
                                </div>

                                <div class="mt-5 pb-1 text-center">
                                    <span class="font-serif text-base text-[#473324]">
                                        {{ number_format($product->price, 0, ',', ' ') }} ₽
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($products->count() > 3)
                    <button
                        type="button"
                        x-on:click="scrollBy(-1)"
                        aria-label="Назад"
                        class="flex absolute left-1 sm:-left-4 top-1/3 -translate-y-1/2 w-9 h-9 items-center justify-center text-[#473324]/70 hover:text-[#473324] transition z-10"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        x-on:click="scrollBy(1)"
                        aria-label="Вперёд"
                        class="flex absolute right-1 sm:-right-4 top-1/3 -translate-y-1/2 w-9 h-9 items-center justify-center text-[#473324]/70 hover:text-[#473324] transition z-10"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                @endif

                @if ($products->count() > 3)
                    <div class="flex justify-center gap-1.5 mt-3">
                        @foreach ($products as $i => $product)
                            <button
                                type="button"
                                @click="goTo({{ $i }})"
                                :class="idx === {{ $i }} ? 'bg-[#c88a7b] w-5' : 'bg-[#dbc9bb] w-2.5'"
                                class="h-2.5 rounded-full transition-all"
                                aria-label="Товар {{ $i + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if ($deletingProductId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#473324]/40 backdrop-blur-xs p-4">
            <div class="w-full max-w-sm bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xl space-y-4">
                <h3 class="font-serif text-xl text-[#473324]">Удалить товар?</h3>
                <p class="text-sm text-[#473324]/80">
                    Товар и все его фотографии будут удалены без возможности восстановления.
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button"
                        wire:click="cancelDeleteProduct"
                        class="px-4 py-2 rounded-xl border border-[#e2cfbe] bg-white text-sm text-[#473324] hover:bg-[#f5ebe1] transition"
                    >
                        Отмена
                    </button>
                    <button
                        type="button"
                        wire:click="deleteProduct"
                        class="px-5 py-2 rounded-xl bg-[#b5473c] text-white text-sm font-medium hover:bg-[#9c3a30] transition"
                    >
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    @endif
</section>
