<div>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <h2 class="font-serif text-2xl sm:text-3xl text-[#473324]">
            {{ $currentCategory?->name ?? 'Все товары' }}
        </h2>

        <div class="relative">
            <select
                wire:model.live="categoryId"
                class="rounded-xl border-[#e2cfbe] bg-white px-4 py-2.5 pe-9 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b] cursor-pointer"
            >
                <option value="">Все категории</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="py-16 text-center text-sm text-[#473324]/50 border border-dashed border-[#dbc9bb] rounded-2xl">
            В этой категории пока нет товаров.
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
            @foreach ($products as $product)
                @php $firstPic = $product->pictures[0] ?? null; @endphp
                <div wire:key="catalog-product-{{ $product->id }}" class="snap-start">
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

                        <div class="mt-5 pb-1 px-1">
                            <h3 class="font-serif text-base text-[#473324] leading-snug text-center line-clamp-2">
                                {{ $product->name }}
                            </h3>
                            <p class="mt-1 text-center text-sm text-[#473324]/70">
                                {{ number_format($product->price, 0, ',', ' ') }} ₽
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($products->hasMorePages())
            <div class="mt-10 flex justify-center">
                <button
                    type="button"
                    wire:click="loadMore"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#c88a7b] text-[#473324] text-sm font-medium shadow-sm hover:bg-[#b97868] transition disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="loadMore">Показать ещё</span>
                    <span wire:loading wire:target="loadMore">Загрузка…</span>
                </button>
            </div>
        @endif
    @endif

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
</div>
