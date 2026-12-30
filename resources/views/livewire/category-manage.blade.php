<section class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-serif text-2xl text-[#473324]">
            Категории товаров
        </h2>

        @if (session()->has('category_message'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 3500)"
                x-show="show"
                x-transition
                class="px-4 py-1.5 rounded-xl bg-[#e6efe3] border border-[#c3d9bc] text-xs sm:text-sm text-[#35522d]"
            >
                {{ session('category_message') }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">
        <!-- Левая часть: Форма добавления категории -->
        <form wire:submit="save" class="xl:col-span-4 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-serif text-lg text-[#473324]">Добавить категорию</h3>

            <!-- Название категории -->
            <div>
                <label for="category-name" class="block text-sm text-[#473324]/80 mb-1.5">
                    Название категории
                </label>
                <input
                    id="category-name"
                    type="text"
                    wire:model.live.debounce.300ms="name"
                    placeholder="Например: Цветы из мыла"
                    class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                >
                @if ($name !== '')
                    <p class="mt-1 text-xs text-[#473324]/55 truncate">
                        URL (slug): <span class="font-mono text-[#7c5c46]">{{ \Illuminate\Support\Str::slug($name) ?: '—' }}</span>
                    </p>
                @endif
                @error('name')
                    <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Дроп-зона для обложки -->
            <div>
                <label class="block text-sm text-[#473324]/80 mb-1.5">
                    Обложка категории
                </label>

                <div
                    x-data="{ isDragging: false }"
                    x-on:dragover.prevent="isDragging = true"
                    x-on:dragleave.prevent="isDragging = false"
                    x-on:drop.prevent="
                        isDragging = false;
                        if ($event.dataTransfer.files.length) {
                            $refs.fileInput.files = $event.dataTransfer.files;
                            $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    "
                    class="relative"
                >
                    <input
                        x-ref="fileInput"
                        id="category-image"
                        type="file"
                        wire:model="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden"
                    >

                    @if ($image)
                        <!-- Предпросмотр выбранной обложки -->
                        <div class="relative rounded-xl border border-[#dec9b6] bg-white p-2.5">
                            <img
                                src="{{ $image->temporaryUrl() }}"
                                alt="Предпросмотр обложки"
                                loading="lazy"
                                class="w-full h-40 object-cover rounded-lg"
                            >
                            <button
                                type="button"
                                wire:click="removeTempImage"
                                title="Убрать фото"
                                class="absolute top-4 right-4 w-7 h-7 rounded-full bg-[#473324]/80 text-white hover:bg-[#473324] flex items-center justify-center transition"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @else
                        <!-- Область перетаскивания / выбора файла -->
                        <label
                            for="category-image"
                            :class="isDragging ? 'border-[#c88a7b] bg-[#f3e4d7]' : 'border-[#dec9b6] bg-[#f8f1eb]/70'"
                            class="block border-2 border-dashed rounded-xl p-6 text-center hover:border-[#c88a7b] transition cursor-pointer"
                        >
                            <div wire:loading.remove wire:target="image">
                                <svg class="w-8 h-8 mx-auto text-[#b89f8d] mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                </svg>
                                <p class="text-xs text-[#473324]/75">
                                    Перетащите изображение сюда<br>или <span class="underline text-[#b97868]">выберите файл</span>
                                </p>
                                <p class="mt-1 text-[11px] text-[#473324]/45">JPG, PNG, WebP до 20 МБ</p>
                            </div>

                            <div wire:loading wire:target="image" class="py-3 text-xs text-[#7c5c46]">
                                Загрузка изображения...
                            </div>
                        </label>
                    @endif
                </div>

                @error('image')
                    <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Кнопка добавления -->
            <div class="pt-1 flex justify-end">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save, image"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#c88a7b] text-white text-sm font-medium hover:bg-[#b97868] disabled:opacity-60 transition shadow-2xs"
                >
                    <span wire:loading.remove wire:target="save">+ Добавить категорию</span>
                    <span wire:loading wire:target="save">Сохранение...</span>
                </button>
            </div>
        </form>

        <!-- Правая часть: Карусель из добавленных категорий -->
        <div
            x-data="{
                scrollLeft() { $refs.carousel.scrollBy({ left: -240, behavior: 'smooth' }) },
                scrollRight() { $refs.carousel.scrollBy({ left: 240, behavior: 'smooth' }) }
            }"
            class="xl:col-span-8 bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xs min-w-0"
        >
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-[#473324]/75">
                    Добавленные категории ({{ $categories->count() }})
                </span>

                @if ($categories->count() > 0)
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="scrollLeft()"
                            aria-label="Назад"
                            class="w-8 h-8 rounded-full border border-[#e2cfbe] bg-white text-[#473324] hover:bg-[#f5ebe1] flex items-center justify-center transition"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="scrollRight()"
                            aria-label="Вперёд"
                            class="w-8 h-8 rounded-full border border-[#e2cfbe] bg-white text-[#473324] hover:bg-[#f5ebe1] flex items-center justify-center transition"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            @if ($categories->isEmpty())
                <div class="py-16 text-center text-sm text-[#473324]/50 border border-dashed border-[#e7d6c6] rounded-xl">
                    Категорий пока нет. Добавьте первую категорию через форму слева.
                </div>
            @else
                <!-- Горизонтальная карусель карточек -->
                <div
                    x-ref="carousel"
                    class="flex gap-4 overflow-x-auto pb-3 snap-x snap-mandatory scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                >
                    @foreach ($categories as $category)
                        <div wire:key="category-{{ $category->id }}" class="snap-start shrink-0 w-44 bg-white border border-[#ead9ca] rounded-xl p-2.5 shadow-2xs flex flex-col justify-between">
                            <div>
                                                                <!-- Обложка категории -->
                                <div class="w-full h-32 rounded-lg bg-[#efe2d5] mb-3 overflow-hidden flex items-center justify-center text-[#9e8573]">
                                    @if ($category->image)
                                        <img
                                            src="{{ Storage::url($category->image) }}"
                                            alt="{{ $category->name }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <svg class="w-8 h-8 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg>
                                    @endif
                                </div>

                                <p class="font-serif text-base text-center text-[#473324] leading-snug px-1">
                                    {{ $category->name }}
                                </p>
                            </div>

                            <!-- Кнопки редактировать / удалить -->
                            <div class="flex items-center justify-center gap-3 pt-3 mt-3 border-t border-[#f2e6db]">
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $category->id }})"
                                    title="Редактировать"
                                    class="p-1.5 rounded-lg text-[#7c6554] hover:text-[#473324] hover:bg-[#f5ebe1] transition"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                        <path d="m15 5 4 4" />
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    wire:click="confirmDelete({{ $category->id }})"
                                    title="Удалить"
                                    class="p-1.5 rounded-lg text-[#b36b5e] hover:text-[#964b3e] hover:bg-[#faeae6] transition"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18" />
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Модальное окно редактирования категории -->
    @if ($editingCategoryId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#473324]/40 backdrop-blur-xs p-4">
            <div class="w-full max-w-md bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-serif text-xl text-[#473324]">Редактировать категорию</h3>
                    <button type="button" wire:click="closeEdit" class="p-1 rounded-lg text-[#473324]/60 hover:text-[#473324]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="updateCategory" class="space-y-4">
                    <div>
                        <label for="edit-category-name" class="block text-sm text-[#473324]/80 mb-1.5">
                            Название категории
                        </label>
                        <input
                            id="edit-category-name"
                            type="text"
                            wire:model="editingName"
                            class="w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] focus:border-[#c88a7b] focus:ring-[#c88a7b]"
                        >
                        @error('editingName')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-[#473324]/80 mb-1.5">
                            Обложка
                        </label>

                        <div class="mb-2.5 rounded-xl border border-[#dec9b6] bg-white p-2">
                            @if ($editingImage)
                                <img src="{{ $editingImage->temporaryUrl() }}" alt="Новая обложка" loading="lazy" class="w-full h-36 object-cover rounded-lg">
                            @elseif ($existingImage)
                                <img src="{{ Storage::url($existingImage) }}" alt="Текущая обложка" loading="lazy" class="w-full h-36 object-cover rounded-lg">
                            @endif
                        </div>

                        <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#dec9b6] bg-[#f8f1eb] text-xs text-[#473324] hover:border-[#c88a7b] transition cursor-pointer">
                            <span>Заменить изображение</span>
                            <input type="file" wire:model="editingImage" accept="image/jpeg,image/png,image/webp" class="hidden">
                        </label>
                        <span wire:loading wire:target="editingImage" class="ms-2 text-xs text-[#7c5c46]">Загрузка...</span>

                        @error('editingImage')
                            <p class="mt-1 text-xs text-[#b5473c]">{{ $message }}</p>
                        @enderror
                    </div>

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
                            wire:target="updateCategory, editingImage"
                            class="px-5 py-2 rounded-xl bg-[#c88a7b] text-white text-sm font-medium hover:bg-[#b97868] transition"
                        >
                            Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Модальное окно подтверждения удаления -->
    @if ($deletingCategoryId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#473324]/40 backdrop-blur-xs p-4">
            <div class="w-full max-w-sm bg-[#fdf9f6] border border-[#e7d6c6] rounded-2xl p-6 shadow-xl space-y-4">
                <h3 class="font-serif text-xl text-[#473324]">Удалить категорию?</h3>
                <p class="text-sm text-[#473324]/80">
                    Категория и её обложка будут удалены без возможности восстановления.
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
                        wire:click="deleteCategory"
                        class="px-5 py-2 rounded-xl bg-[#b5473c] text-white text-sm font-medium hover:bg-[#9c3a30] transition"
                    >
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    @endif
</section>

