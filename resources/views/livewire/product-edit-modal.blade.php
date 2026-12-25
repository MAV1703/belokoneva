<div>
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
</div>
