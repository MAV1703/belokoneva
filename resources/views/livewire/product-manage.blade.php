<section class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-serif text-2xl text-[#473324]">
            Товары
        </h2>

        @if (session()->has('product_message'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 3500)"
                x-show="show"
                x-transition
                class="px-4 py-1.5 rounded-xl bg-[#e6efe3] border border-[#c3d9bc] text-xs sm:text-sm text-[#35522d]"
            >
                {{ session('product_message') }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">
        <!-- Левая часть: Форма добавления товара -->
        <form wire:submit="save" class="xl:col-span-4 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xs h-full flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <h3 class="font-serif text-lg text-[#473324]">Добавить товар</h3>

                <!-- Название -->
                <div>
                    <label for="product-name" class="block text-sm text-[#473324]/80 mb-1.5">
                        Название
                    </label>
                    <input
                        id="product-name"
                        type="text"
                        wire:model="name"
                        placeholder="Букет из мыла «Тюльпаны»"
                        class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Описание -->
                <div>
                    <label for="product-description" class="block text-sm text-[#473324]/80 mb-1.5">
                        Описание
                    </label>
                    <textarea
                        id="product-description"
                        rows="3"
                        wire:model="description"
                        placeholder="Нежный букет из мыла ручной работы..."
                        class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                    ></textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Категория и Цена в одну строку -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="product-category" class="block text-sm text-[#473324]/80 mb-1.5">
                            Категория
                        </label>
                        <select
                            id="product-category"
                            wire:model="category_id"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                            <option value="">Выберите...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="product-price" class="block text-sm text-[#473324]/80 mb-1.5">
                            Цена, ₽
                        </label>
                        <input
                            id="product-price"
                            type="number"
                            min="1"
                            step="1"
                            wire:model="price"
                            placeholder="2490"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        @error('price')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Дроп-зона для фотографий (мультизагрузка) -->
                <div>
                    <label class="block text-sm text-[#473324]/80 mb-1.5">
                        Фотографии товара
                    </label>

                    <div
                        x-data="{ isDragging: false }"
                        x-on:dragover.prevent="isDragging = true"
                        x-on:dragleave.prevent="isDragging = false"
                        x-on:drop.prevent="
                            isDragging = false;
                            if ($event.dataTransfer.files.length) {
                                $refs.productFiles.files = $event.dataTransfer.files;
                                $refs.productFiles.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        "
                    >
                        <input
                            x-ref="productFiles"
                            id="product-pictures"
                            type="file"
                            wire:model="pictures"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            class="hidden"
                        >

                        <label
                            for="product-pictures"
                            :class="isDragging ? 'border-[#c88a7b] bg-[#f3e4d7]' : 'border-[#dec9b6] bg-[#f8f1eb]/70'"
                            class="block border-2 border-dashed rounded-xl p-5 text-center hover:border-[#c88a7b] transition cursor-pointer"
                        >
                            <div wire:loading.remove wire:target="pictures">
                                <svg class="w-7 h-7 mx-auto text-[#b89f8d] mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" y1="3" x2="12" y2="15" />
                                </svg>
                                <p class="text-xs text-[#473324]/75">
                                    Перетащите фото сюда или <span class="underline text-[#b97868]">выберите файлы</span>
                                </p>
                                <p class="mt-1 text-[11px] text-[#473324]/45">Можно выбрать несколько (JPG, PNG, WebP до 20 МБ)</p>
                            </div>

                            <div wire:loading wire:target="pictures" class="py-2 text-xs text-[#7c5c46]">
                                Загрузка фотографий...
                            </div>
                        </label>
                    </div>

                    @if (! empty($pictures))
                        <div class="grid grid-cols-4 gap-2 mt-2.5">
                            @foreach ($pictures as $index => $photo)
                                <div wire:key="temp-pic-{{ $index }}" class="relative group aspect-square rounded-lg overflow-hidden border border-[#dec9b6] bg-white">
                                    <img src="{{ $photo->temporaryUrl() }}" alt="" loading="lazy" class="w-full h-full object-contain">
                                    <button
                                        type="button"
                                        wire:click="removeTempPicture({{ $index }})"
                                        title="Убрать фото"
                                        class="absolute top-1 right-1 w-5 h-5 rounded-full bg-[#473324]/80 text-white hover:bg-[#473324] flex items-center justify-center transition"
                                    >
                                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path d="M18 6 6 18M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @error('pictures')
                        <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                    @enderror
                    @error('pictures.*')
                        <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Чекбокс Популярное (на главную) -->
                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none pt-1">
                    <input
                        type="checkbox"
                        wire:model="is_popular"
                        class="rounded border-[#d6c2b0] text-[#c88a7b] focus:ring-[#c88a7b]"
                    >
                    <span class="text-sm text-[#473324]/85">Популярное (показывать на главной)</span>
                </label>
            </div>

                        <!-- Кнопка добавления -->
            <div class="pt-1 flex justify-end">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save, pictures"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#c88a7b] text-white text-sm font-medium hover:bg-[#b97868] disabled:opacity-60 transition shadow-2xs"
                >
                    <span wire:loading.remove wire:target="save">+ Добавить</span>
                    <span wire:loading wire:target="save">Сохранение...</span>
                </button>
            </div>
        </form>

        <!-- Правая часть: Список товаров -->
        <div class="xl:col-span-8 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xs min-w-0 h-full flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <span class="text-sm text-[#473324]/75">
                    Список товаров ({{ $products->count() }})
                </span>
                <span class="text-xs text-[#473324]/50">
                    ★ — отображается на главной
                </span>
            </div>

            @if ($products->isEmpty())
                <div class="flex-1 flex items-center justify-center py-16 text-center text-sm text-[#473324]/50 border border-dashed border-[#e7d6c6] rounded-xl">
                    Товаров пока нет. Добавьте первый товар через форму слева.
                </div>
            @else
                <div class="overflow-auto max-h-[70vh]">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#ead9ca] text-xs uppercase tracking-wider text-[#473324]/60">
                                <th class="pb-3 pr-3 font-medium">Фото</th>
                                <th class="pb-3 px-3 font-medium">Название</th>
                                <th class="pb-3 px-3 font-medium">Категория</th>
                                <th class="pb-3 px-3 font-medium">Цена</th>
                                <th class="pb-3 px-3 text-center font-medium">На главной</th>
                                <th class="pb-3 pl-3 text-right font-medium">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f0e3d7] text-sm">
                            @foreach ($products as $product)
                                @php
                                    $firstPic = $product->pictures[0] ?? null;
                                    $picCount = count($product->pictures ?? []);
                                @endphp
                                <tr wire:key="product-{{ $product->id }}" class="hover:bg-[#f7ede4]/60 transition">
                                    <!-- Фото -->
                                    <td class="py-3.5 pr-3">
                                        <div class="relative w-12 h-12 rounded-xl bg-[#efe2d5] overflow-hidden flex items-center justify-center text-[#9e8573] shrink-0">
                                            @if ($firstPic)
                                                <img src="{{ asset('storage/' . $firstPic) }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-contain">
                                                @if ($picCount > 1)
                                                    <span class="absolute bottom-0.5 right-0.5 px-1 rounded bg-[#473324]/75 text-white text-[10px] leading-tight">
                                                        +{{ $picCount - 1 }}
                                                    </span>
                                                @endif
                                            @else
                                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Название и описание -->
                                    <td class="py-3.5 px-3 max-w-[240px]">
                                        <div class="font-serif text-base text-[#473324] leading-snug">
                                            {{ $product->name }}
                                        </div>
                                        @if ($product->description)
                                            <div class="text-xs text-[#473324]/60 truncate">
                                                {{ $product->description }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Категория -->
                                    <td class="py-3.5 px-3">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs bg-[#f2e2d4] text-[#6d5341] whitespace-nowrap">
                                            {{ $product->category?->name ?? 'Без категории' }}
                                        </span>
                                    </td>

                                    <!-- Цена -->
                                    <td class="py-3.5 px-3 font-medium text-[#473324] whitespace-nowrap">
                                        {{ number_format($product->price, 0, ',', ' ') }} ₽
                                    </td>

                                    <!-- Переключатель Популярное -->
                                    <td class="py-3.5 px-3 text-center">
                                        <button
                                            type="button"
                                            wire:click="togglePopular({{ $product->id }})"
                                            title="{{ $product->is_popular ? 'Убрать с главной' : 'Показать на главной' }}"
                                            class="p-1.5 rounded-lg hover:bg-[#efe1d3] transition {{ $product->is_popular ? 'text-[#d48b3b]' : 'text-[#473324]/25 hover:text-[#473324]/50' }}"
                                        >
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="{{ $product->is_popular ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                            </svg>
                                        </button>
                                    </td>

                                    <!-- Действия -->
                                    <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button
                                                type="button"
                                                wire:click="openEdit({{ $product->id }})"
                                                title="Редактировать"
                                                class="p-2 rounded-lg text-[#7c6554] hover:text-[#473324] hover:bg-[#efe1d3] transition"
                                            >
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                    <path d="m15 5 4 4" />
                                                </svg>
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="confirmDelete({{ $product->id }})"
                                                title="Удалить"
                                                class="p-2 rounded-lg text-[#b36b5e] hover:text-[#964b3e] hover:bg-[#faeae6] transition"
                                            >
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

        <!-- Модальное окно редактирования товара -->
    @if ($editingProductId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#473324]/40 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="w-full max-w-lg bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xl space-y-4 my-auto">
                <div class="flex items-center justify-between">
                    <h3 class="font-serif text-xl text-[#473324]">Редактировать товар</h3>
                    <button type="button" wire:click="closeEdit" class="p-1 rounded-lg text-[#473324]/60 hover:text-[#473324]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="updateProduct" class="space-y-4">
                    <!-- Название -->
                    <div>
                        <label for="edit-product-name" class="block text-sm text-[#473324]/80 mb-1.5">
                            Название
                        </label>
                        <input
                            id="edit-product-name"
                            type="text"
                            wire:model="editingName"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        @error('editingName')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Описание -->
                    <div>
                        <label for="edit-product-description" class="block text-sm text-[#473324]/80 mb-1.5">
                            Описание
                        </label>
                        <textarea
                            id="edit-product-description"
                            rows="3"
                            wire:model="editingDescription"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        ></textarea>
                        @error('editingDescription')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Категория и Цена -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="edit-product-category" class="block text-sm text-[#473324]/80 mb-1.5">
                                Категория
                            </label>
                            <select
                                id="edit-product-category"
                                wire:model="editingCategoryId"
                                class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                            >
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('editingCategoryId')
                                <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="edit-product-price" class="block text-sm text-[#473324]/80 mb-1.5">
                                Цена, ₽
                            </label>
                            <input
                                id="edit-product-price"
                                type="number"
                                min="1"
                                step="1"
                                wire:model="editingPrice"
                                class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                            >
                            @error('editingPrice')
                                <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Фотографии товара -->
                    <div>
                        <label class="block text-sm text-[#473324]/80 mb-1.5">
                            Фотографии товара
                        </label>

                        @if (! empty($existingPictures) || ! empty($editingPictures))
                            <div class="grid grid-cols-4 gap-2 mb-2.5">
                                @foreach ($existingPictures as $index => $path)
                                    <div wire:key="existing-pic-{{ $index }}" class="relative aspect-square rounded-lg overflow-hidden border border-[#dec9b6] bg-white">
                                        <img src="{{ asset('storage/' . $path) }}" alt="" loading="lazy" class="w-full h-full object-contain">
                                        <button
                                            type="button"
                                            wire:click="removeExistingPicture({{ $index }})"
                                            title="Удалить фото"
                                            class="absolute top-1 right-1 w-5 h-5 rounded-full bg-[#b5473c]/90 text-white hover:bg-[#b5473c] flex items-center justify-center transition"
                                        >
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M18 6 6 18M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach

                                @foreach ($editingPictures as $index => $photo)
                                    <div wire:key="edit-temp-pic-{{ $index }}" class="relative aspect-square rounded-lg overflow-hidden border border-[#c88a7b] bg-white">
                                        <img src="{{ $photo->temporaryUrl() }}" alt="" loading="lazy" class="w-full h-full object-contain">
                                        <button
                                            type="button"
                                            wire:click="removeEditingTempPicture({{ $index }})"
                                            title="Убрать фото"
                                            class="absolute top-1 right-1 w-5 h-5 rounded-full bg-[#473324]/80 text-white hover:bg-[#473324] flex items-center justify-center transition"
                                        >
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M18 6 6 18M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#dec9b6] bg-[#f8f1eb] text-xs text-[#473324] hover:border-[#c88a7b] transition cursor-pointer">
                            <span>+ Добавить ещё фото</span>
                            <input
                                type="file"
                                wire:model="editingPictures"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                class="hidden"
                            >
                        </label>
                        <span wire:loading wire:target="editingPictures" class="ms-2 text-xs text-[#7c5c46]">Загрузка...</span>

                        @error('editingPictures')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                        @error('editingPictures.*')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Популярное -->
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            wire:model="editingIsPopular"
                            class="rounded border-[#d6c2b0] text-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        <span class="text-sm text-[#473324]/85">Популярное (показывать на главной)</span>
                    </label>

                     <!-- Кнопки -->
                    <div class="flex justify-end gap-2 pt-2">
                        <button
                            type="button"
                            wire:click="closeEdit"
                            class="px-4 py-2 rounded-xl border border-[#e2cfbe] bg-white text-sm text-[#473324] hover:bg-[#f5ebe1] transition"
                        >
                            Отмена
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="updateProduct, editingPictures"
                            class="px-5 py-2 rounded-xl bg-[#c88a7b] text-white text-sm font-medium hover:bg-[#b97868] disabled:opacity-60 transition"
                        >
                            Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Модальное окно подтверждения удаления товара -->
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
                        wire:click="cancelDelete"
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