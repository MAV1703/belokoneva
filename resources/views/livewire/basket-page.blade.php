<div>
    <!-- Заголовок страницы -->
    <div class="flex items-center justify-between gap-4 mb-6 sm:mb-8">
        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
            <a
                href="{{ route('main') }}"
                wire:navigate
                aria-label="На главную"
                class="shrink-0 w-10 h-10 sm:w-11 sm:h-11 flex items-center justify-center rounded-full bg-[#fdf9f6] border border-[#e2cfbe] text-[#473324] shadow-xs hover:bg-[#f5ebe1] transition"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
            </a>
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl text-[#473324]">Корзина</h1>
                <p class="mt-1 text-sm sm:text-base text-[#473324]/60">Товары, которые вы выбрали</p>
            </div>
        </div>
        <img
            src="{{ asset('images/spring1.png') }}"
            alt=""
            loading="lazy"
            class="h-10 sm:h-14 w-auto object-contain shrink-0"
        >
    </div>

    @if ($items->isEmpty())
        <div class="bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-10 text-center shadow-xs">
            <p class="font-serif text-xl text-[#473324] mb-2">Корзина пуста</p>
            <p class="text-sm text-[#473324]/60 mb-5">Добавьте товары из каталога, чтобы оформить заказ.</p>
            <a
                href="{{ route('catalog') }}"
                wire:navigate
                class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#c88a7b] text-[#473324] text-sm font-medium hover:bg-[#b97868] transition"
            >
                Перейти в каталог
            </a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-6 items-stretch">
            <!-- Левая колонка: товары -->
            <div class="flex-1 lg:flex-[7] min-w-0 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-5 sm:p-6 shadow-xs">
                <div class="divide-y divide-[#f0e3d7]">
                    @foreach ($items as $item)
                        @php
                            $product = $item->product;
                            $firstPic = $product?->pictures[0] ?? null;
                            $pending = $product ? ($pendingRemovals[$product->id] ?? null) : null;
                        @endphp
                        @if (! $product)
                            @continue
                        @endif
                        <div wire:key="basket-{{ $item->id }}" class="py-4 first:pt-0 last:pb-0 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <!-- Превью -->
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl bg-[#efe2d5] overflow-hidden shrink-0 flex items-center justify-center {{ $pending ? 'grayscale opacity-60' : '' }}">
                                @if ($firstPic)
                                    <img src="{{ asset('storage/' . $firstPic) }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-contain">
                                @else
                                    <svg class="w-8 h-8 text-[#9e8573]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                        <circle cx="9" cy="9" r="2" />
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                    </svg>
                                @endif
                            </div>

                            <!-- Название, описание, категория -->
                            <div class="flex-1 min-w-0 {{ $pending ? 'opacity-60' : '' }}">
                                <h3 class="font-serif text-base text-[#473324] leading-snug">
                                    {{ $product->name }}
                                </h3>
                                @if ($product->description)
                                    <p class="mt-0.5 text-xs text-[#473324]/60 line-clamp-2">
                                        {{ $product->description }}
                                    </p>
                                @endif
                                @if ($product->category)
                                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[11px] bg-[#f2e2d4] text-[#6d5341]">
                                        {{ $product->category->name }}
                                    </span>
                                @endif
                            </div>

                            <!-- Цена / Количество / Сумма / Удалить -->
                            <div class="flex items-center gap-4 sm:gap-5 shrink-0">
                                <div class="w-20 text-right {{ $pending ? 'opacity-60' : '' }}">
                                    <div class="text-[11px] uppercase tracking-wider text-[#473324]/50 mb-0.5">Цена</div>
                                    <div class="text-sm font-medium text-[#473324] whitespace-nowrap">
                                        {{ number_format($product->price, 0, ',', ' ') }} ₽
                                    </div>
                                </div>

                                @if ($pending)
                                <div
                                    x-data="{ left: Math.max(0, {{ $pending }} - Math.floor(Date.now() / 1000)) }"
                                    x-init="
                                        let timer = setInterval(() => {
                                            left = Math.max(0, {{ $pending }} - Math.floor(Date.now() / 1000));
                                            if (left <= 0) {
                                                clearInterval(timer);
                                                $wire.confirmRemove({{ $product->id }}, {{ $pending }});
                                            }
                                        }, 500);
                                    "
                                    class="flex items-center gap-3"
                                >
                                    <button
                                        type="button"
                                        wire:click="restoreItem({{ $product->id }})"
                                        class="px-4 py-2 rounded-full bg-[#c88a7b] text-[#473324] text-xs font-medium shadow-sm hover:bg-[#b97868] transition whitespace-nowrap"
                                    >
                                        вернуть
                                    </button>
                                    <span class="text-[11px] text-[#473324]/50 whitespace-nowrap">
                                        удаление через <span x-text="left" class="font-semibold text-[#473324]"></span> с
                                    </span>
                                </div>
                                @else
                                <div>
                                    <div class="text-[11px] uppercase tracking-wider text-[#473324]/50 mb-0.5 text-center">Кол-во</div>
                                    <div class="inline-flex items-center gap-0.5 px-1 py-0.5 rounded-full bg-[#f2e2d4] text-[#473324]">
                                        <button
                                            type="button"
                                            wire:click="changeQuantity({{ $product->id }}, -1)"
                                            aria-label="Уменьшить количество"
                                            class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-[#e2cfbe] transition"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                                <path d="M5 12h14" />
                                            </svg>
                                        </button>
                                        <span class="min-w-5 text-center text-xs font-semibold">{{ $item->quantity }}</span>
                                        <button
                                            type="button"
                                            wire:click="changeQuantity({{ $product->id }}, 1)"
                                            aria-label="Увеличить количество"
                                            class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-[#e2cfbe] transition"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                                <path d="M12 5v14M5 12h14" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="w-24 text-right">
                                    <div class="text-[11px] uppercase tracking-wider text-[#473324]/50 mb-0.5">Сумма</div>
                                    <div class="text-sm font-medium text-[#473324] whitespace-nowrap">
                                        {{ number_format($product->price * $item->quantity, 0, ',', ' ') }} ₽
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    wire:click="removeItem({{ $product->id }})"
                                    title="Удалить из корзины"
                                    class="w-9 h-9 flex items-center justify-center rounded-full bg-[#f2e2d4] text-[#473324] hover:bg-[#b5473c] transition shrink-0"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18" />
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Правая колонка: заказ -->
            <div
                class="flex-1 lg:flex-[3] min-w-0 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col"
                x-data="{
                    save() {
                        localStorage.setItem('basket_form', JSON.stringify({
                            customerName: document.getElementById('customer-name')?.value ?? '',
                            phone: document.getElementById('customer-phone')?.value ?? '',
                            cityQuery: document.getElementById('customer-city')?.value ?? '',
                            city: $wire.city ?? null,
                            cityId: $wire.cityId ?? null,
                            agreeOffer: document.getElementById('agree-offer')?.checked ?? false,
                            agreePrivacy: document.getElementById('agree-privacy')?.checked ?? false,
                        }));
                    },
                    restore() {
                        try {
                            const s = JSON.parse(localStorage.getItem('basket_form') || 'null');
                            if (!s) return;
                            if (s.customerName) $wire.set('customerName', s.customerName);
                            if (s.phone) {
                                $wire.set('phone', s.phone);
                                const el = document.getElementById('customer-phone');
                                if (el) el.value = s.phone;
                            }
                            if (s.city) $wire.set('city', s.city);
                            if (s.cityId) $wire.set('cityId', s.cityId);
                            if (s.cityQuery) $wire.set('cityQuery', s.cityQuery);
                            if (s.agreeOffer) $wire.set('agreeOffer', true);
                            if (s.agreePrivacy) $wire.set('agreePrivacy', true);
                        } catch (e) {}
                    }
                }"
                x-init="restore()"
                x-on:input.debounce.300ms="save()"
                x-on:change.debounce.300ms="save()"
                x-on:click="setTimeout(() => save(), 400)"
                x-on:basket-order-submitted.window="localStorage.removeItem('basket_form')"
            >
                <h2 class="font-serif text-2xl text-[#473324]">Ваш заказ</h2>
                <p class="mt-1 text-sm text-[#473324]/70">
                    Товары: {{ $totalQty }} шт.
                </p>

                <div class="mt-5 space-y-1.5 text-sm text-[#473324]/80">
                    <p>Доставка оплачивается отдельно</p>
                    <p class="text-xs text-[#473324]/55">Отправьте заявку, и мы свяжемся с вами в ближайшее время для уточнения деталей.</p>
                </div>

                <div class="mt-auto pt-6">
                    <div class="flex items-center justify-between border-t border-[#ead9ca] pt-4">
                        <span class="font-serif text-lg text-[#473324]">Итого:</span>
                        <span class="font-serif text-xl text-[#473324]">
                            {{ number_format($total, 0, ',', ' ') }} ₽
                        </span>
                    </div>

                    <!-- Контактные данные -->
                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="customer-name" class="block text-sm text-[#473324]/80 mb-1.5">
                                Как вас зовут?
                            </label>
                            <input
                                id="customer-name"
                                type="text"
                                wire:model="customerName"
                                placeholder="Имя"
                                class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                            >
                            @error('customerName')
                                <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer-phone" class="block text-sm text-[#473324]/80 mb-1.5">
                                Номер телефона
                            </label>
                            <input
                                id="customer-phone"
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
                                    $wire.phone = out;
                                "
                                class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ open: false }" x-on:click.outside="open = false">
                            <label for="customer-city" class="block text-sm text-[#473324]/80 mb-1.5">
                                Ваш город
                            </label>
                            <div class="relative">
                                <input
                                    id="customer-city"
                                    type="text"
                                    wire:model.live.debounce.300ms="cityQuery"
                                    x-on:focus="open = true"
                                    x-on:input="open = true"
                                    placeholder="Начните вводить название города"
                                    autocomplete="off"
                                    class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                                >
                                @if (trim((string) $cityQuery) !== '')
                                    <div
                                        x-show="open"
                                        x-cloak
                                        class="absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto rounded-xl border border-[#e7d6c6] bg-[#fdf9f6] shadow-lg"
                                    >
                                        @forelse ($cityResults as $result)
                                            <button
                                                type="button"
                                                wire:click="selectCity({{ $result['id'] }})"
                                                x-on:click="open = false"
                                                class="block w-full px-3.5 py-2 text-start text-sm text-[#473324] hover:bg-[#f2e2d4] transition"
                                            >
                                                {{ $result['text'] }}
                                            </button>
                                        @empty
                                            <div class="px-3.5 py-2 text-sm text-[#473324]/50">
                                                Город не найден
                                            </div>
                                        @endforelse
                                    </div>
                                @endif
                            </div>
                            @error('cityId')
                                <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if (session()->has('order_message'))
                        <div class="mt-4 px-4 py-2.5 rounded-xl bg-[#e6efe3] border border-[#c3d9bc] text-sm text-[#35522d]">
                            {{ session('order_message') }}
                        </div>
                    @endif

                    <!-- Согласия -->
                    <div class="mt-5 space-y-2.5">
                        <label class="flex items-start gap-2.5 text-sm text-[#473324]/80 cursor-pointer">
                            <input
                                id="agree-offer"
                                type="checkbox"
                                wire:model="agreeOffer"
                                class="mt-0.5 w-4 h-4 rounded border-[#e2cfbe] text-[#c88a7b] accent-[#c88a7b] focus:ring-[#c88a7b]"
                            >
                            <span>
                                Я согласен(на) с условиями
                                <a href="{{ route('offer') }}" wire:navigate class="text-[#9c6354] underline underline-offset-2 hover:text-[#c88a7b] transition">публичной оферты</a>
                            </span>
                        </label>
                        @error('agreeOffer')
                            <p class="text-xs text-[#b5473c] -mt-1 ps-7">{{ $message }}</p>
                        @enderror

                        <label class="flex items-start gap-2.5 text-sm text-[#473324]/80 cursor-pointer">
                            <input
                                id="agree-privacy"
                                type="checkbox"
                                wire:model="agreePrivacy"
                                class="mt-0.5 w-4 h-4 rounded border-[#e2cfbe] text-[#c88a7b] accent-[#c88a7b] focus:ring-[#c88a7b]"
                            >
                            <span>
                                Я согласен(на) с
                                <a href="{{ route('privacy') }}" wire:navigate class="text-[#9c6354] underline underline-offset-2 hover:text-[#c88a7b] transition">политикой конфиденциальности</a>
                            </span>
                        </label>
                        @error('agreePrivacy')
                            <p class="text-xs text-[#b5473c] -mt-1 ps-7">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="button"
                        wire:click="submitOrder"
                        @disabled(! $agreeOffer || ! $agreePrivacy)
                        class="mt-5 w-full px-6 py-3 rounded-xl bg-[#c88a7b] text-[#473324] text-sm font-medium hover:bg-[#b97868] transition shadow-2xs disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#c88a7b]"
                    >
                        Отправить заявку
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
