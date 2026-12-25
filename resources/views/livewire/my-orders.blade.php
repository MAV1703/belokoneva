<div>
    <div class="flex items-start justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl text-[#473324]">Мои заказы</h1>
            <p class="mt-1 text-sm text-[#473324]/60">История ваших заказов на сайте</p>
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

    @unless ($authorized)
        @unless ($searched)
            <!-- Поиск заказов по имени и телефону -->
            <div class="bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-5 sm:p-6 shadow-xs max-w-xl">
                <p class="text-sm text-[#473324]/70 mb-4">
                    Введите имя и номер телефона, указанные при оформлении заказа, чтобы посмотреть его статус.
                </p>

                <div class="space-y-4">
                    <div>
                        <label for="lookup-name" class="block text-sm text-[#473324]/80 mb-1.5">Ваше имя</label>
                        <input
                            id="lookup-name"
                            type="text"
                            wire:model="lookupName"
                            placeholder="Имя"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        @error('lookupName')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lookup-phone" class="block text-sm text-[#473324]/80 mb-1.5">Номер телефона</label>
                        <input
                            id="lookup-phone"
                            type="tel"
                            placeholder="+7 (___) ___-__-__"
                            x-data
                            x-on:input="
                                let el = $event.target;
                                let d = el.value.replace(/\D/g, '').replace(/^[78]/, '').slice(0, 10);
                                let out = d.length ? '+7(' + d.slice(0, 3) : '';
                                if (d.length >= 3) out += ')';
                                if (d.length > 3) out += d.slice(3, 6);
                                if (d.length > 6) out += '-' + d.slice(6, 8);
                                if (d.length > 8) out += '-' + d.slice(8, 10);
                                el.value = out;
                                $wire.lookupPhone = out;
                            "
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        @error('lookupPhone')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="button"
                        wire:click="findOrders"
                        class="w-full px-6 py-3 rounded-xl bg-[#c88a7b] text-[#473324] text-sm font-medium hover:bg-[#b97868] transition shadow-2xs"
                    >
                        Найти заказы
                    </button>
                </div>
            </div>
        @endunless
    @endunless

    @if ($orders->isNotEmpty())
        <div class="space-y-4">
            @foreach ($orders as $order)
                @php
                    $itemPics = $order->items
                        ->map(fn ($item) => $item->product?->pictures[0] ?? null)
                        ->filter()
                        ->values();
                    $productNames = $order->items
                        ->map(fn ($item) => $item->product?->name)
                        ->filter()
                        ->implode(', ');
                @endphp
                <div class="bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row gap-4">
                    <!-- Превью: карусель фото всех позиций заказа -->
                    <div class="w-full sm:w-40 shrink-0" x-data="{
                        idx: 0,
                        goTo(i) { const el = $refs.track.children[i]; if (el) $refs.track.scrollTo({ left: el.offsetLeft, behavior: 'smooth' }); },
                        sync() { const t = $refs.track; let best = 0, bd = Infinity; Array.from(t.children).forEach((c, i) => { const d = Math.abs(c.offsetLeft - t.scrollLeft); if (d < bd) { bd = d; best = i; } }); this.idx = best; }
                    }">
                        <div class="h-28 sm:h-32 rounded-xl bg-[#efe2d5] overflow-hidden">
                            @if ($itemPics->isNotEmpty())
                                <div class="relative h-full">
                                    <div x-ref="track" x-on:scroll.throttle.100ms="sync" class="flex h-full overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                                        @foreach ($itemPics as $pic)
                                            <div class="w-full h-full shrink-0 snap-start flex items-center justify-center">
                                                <img src="{{ asset('storage/' . $pic) }}" alt="" loading="lazy" class="w-full h-full object-contain">
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($itemPics->count() > 1)
                                        <button
                                            type="button"
                                            aria-label="Предыдущее фото"
                                            @click="$refs.track.scrollBy({ left: -$refs.track.clientWidth, behavior: 'smooth' })"
                                            class="absolute left-1 top-1/2 -translate-y-1/2 z-10 w-7 h-7 flex items-center justify-center text-[#473324]/70 hover:text-[#473324] transition"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m15 18-6-6 6-6" />
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            aria-label="Следующее фото"
                                            @click="$refs.track.scrollBy({ left: $refs.track.clientWidth, behavior: 'smooth' })"
                                            class="absolute right-1 top-1/2 -translate-y-1/2 z-10 w-7 h-7 flex items-center justify-center text-[#473324]/70 hover:text-[#473324] transition"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m9 18 6-6-6-6" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-[#9e8573]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                        <circle cx="9" cy="9" r="2" />
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        @if ($itemPics->count() > 1)
                            <div class="flex justify-center gap-1.5 mt-2">
                                @foreach ($itemPics as $i => $pic)
                                    <button
                                        type="button"
                                        @click="goTo({{ $i }})"
                                        :class="idx === {{ $i }} ? 'bg-[#c88a7b] w-4' : 'bg-[#dbc9bb] w-2'"
                                        class="h-2 rounded-full transition-all"
                                        aria-label="Фото {{ $i + 1 }}"
                                    ></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Информация о заказе -->
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                            <span class="font-serif text-lg text-[#473324]">Заказ №{{ $order->id }}</span>
                            <span class="text-xs text-[#473324]/50">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                        </div>

                        <dl class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-sm">
                            <div class="flex gap-2 min-w-0">
                                <dt class="text-[#473324]/50 shrink-0">Имя:</dt>
                                <dd class="text-[#473324] truncate">{{ $order->name }}</dd>
                            </div>
                            <div class="flex gap-2 min-w-0">
                                <dt class="text-[#473324]/50 shrink-0">Телефон:</dt>
                                <dd class="text-[#473324]">{{ $order->phone }}</dd>
                            </div>
                            <div class="flex gap-2 min-w-0">
                                <dt class="text-[#473324]/50 shrink-0">Город:</dt>
                                <dd class="text-[#473324] truncate">{{ $order->delivery_city }}</dd>
                            </div>
                            <div class="flex gap-2 min-w-0">
                                <dt class="text-[#473324]/50 shrink-0">Товары:</dt>
                                <dd class="text-[#473324] truncate">{{ $productNames ?: '—' }}</dd>
                            </div>
                            <div class="flex gap-2 min-w-0">
                                <dt class="text-[#473324]/50 shrink-0">Дата изготовления:</dt>
                                <dd class="text-[#473324]">
                                    {{ $order->production_deadline?->format('d.m.Y') ?? 'Будет добавлена позднее' }}
                                </dd>
                            </div>
                            <div class="flex gap-2 min-w-0">
                                <dt class="text-[#473324]/50 shrink-0">Трек-номер:</dt>
                                <dd class="text-[#473324]">
                                    {{ $order->tracking_number ?? 'Будет добавлен позднее' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif ($authorized || $searched)
        <div class="bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-10 text-center shadow-xs">
            <p class="font-serif text-xl text-[#473324] mb-2">Заказов пока нет</p>
            <p class="text-sm text-[#473324]/60">
                @if ($authorized)
                    Ваши заказы появятся здесь после оформления заявки в корзине.
                @else
                    По указанным данным заказы не найдены. Проверьте имя и номер телефона.
                @endif
            </p>
        </div>
    @endif
</div>
