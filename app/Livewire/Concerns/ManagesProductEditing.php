<?php

namespace App\Livewire\Concerns;

use App\Models\Category;
use App\Models\Product;
use App\Support\ImageStorage;
use Illuminate\Support\Facades\Storage;

trait ManagesProductEditing
{
    // Поля редактирования товара
    public ?int $editingProductId = null;

    public string $editingName = '';

    public string $editingDescription = '';

    public ?int $editingCategoryId = null;

    public string $editingPrice = '';

    public bool $editingIsPopular = false;

    public array $existingPictures = [];

    public array $editingPictures = [];

    public function openEdit(int $productId): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);

        $this->resetErrorBag();
        $product = Product::findOrFail($productId);

        $this->editingProductId = $product->id;
        $this->editingName = $product->name;
        $this->editingDescription = $product->description ?? '';
        $this->editingCategoryId = $product->category_id;
        $this->editingPrice = (string) $product->price;
        $this->editingIsPopular = (bool) $product->is_popular;
        $this->existingPictures = $product->pictures ?? [];
        $this->editingPictures = [];
    }

    public function removeExistingPicture(int $index): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);

        if (isset($this->existingPictures[$index])) {
            $path = $this->existingPictures[$index];
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            unset($this->existingPictures[$index]);
            $this->existingPictures = array_values($this->existingPictures);
        }
    }

    public function removeEditingTempPicture(int $index): void
    {
        if (isset($this->editingPictures[$index])) {
            unset($this->editingPictures[$index]);
            $this->editingPictures = array_values($this->editingPictures);
        }
    }

    public function updateProduct(): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);

        $this->validate([
            'editingName' => 'required|string|min:2|max:150',
            'editingDescription' => 'nullable|string|max:2000',
            'editingCategoryId' => 'required|exists:categories,id',
            'editingPrice' => 'required|integer|min:1|max:10000000',
            'editingPictures' => 'nullable|array|max:10',
            'editingPictures.*' => 'image|mimes:jpg,jpeg,png,webp|max:20480',
            'editingIsPopular' => 'boolean',
        ], [
            'editingName.required' => 'Введите название товара.',
            'editingCategoryId.required' => 'Выберите категорию.',
            'editingPrice.required' => 'Укажите цену товара.',
            'editingPrice.integer' => 'Цена должна быть целым числом.',
            'editingPictures.*.image' => 'Каждый файл должен быть изображением.',
            'editingPictures.*.mimes' => 'Допустимые форматы: JPG, PNG или WebP.',
            'editingPictures.*.max' => 'Максимальный размер фото — 20 МБ.',
        ]);

        $product = Product::findOrFail($this->editingProductId);
        $finalPictures = $this->existingPictures;

        if (! empty($this->editingPictures)) {
            foreach ($this->editingPictures as $photo) {
                $finalPictures[] = ImageStorage::store($photo, 'products');
            }
        }

        if (empty($finalPictures)) {
            $this->addError('editingPictures', 'У товара должно остаться хотя бы одно фото.');

            return;
        }

        $product->update([
            'category_id' => $this->editingCategoryId,
            'name' => trim($this->editingName),
            'description' => trim($this->editingDescription) ?: null,
            'price' => (int) $this->editingPrice,
            'pictures' => $finalPictures,
            'is_popular' => $this->editingIsPopular,
        ]);

        $this->closeEdit();
        $this->dispatch('products-changed');
        session()->flash('product_message', 'Товар обновлён.');
    }

    public function closeEdit(): void
    {
        $this->reset([
            'editingProductId',
            'editingName',
            'editingDescription',
            'editingCategoryId',
            'editingPrice',
            'editingIsPopular',
            'existingPictures',
            'editingPictures',
        ]);
        $this->resetErrorBag();
    }

    public function editingCategories()
    {
        return Category::orderBy('name')->get();
    }
}
