<?php

namespace App\Livewire;

use App\Livewire\Concerns\ManagesProductEditing;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageStorage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductManage extends Component
{
    use ManagesProductEditing;
    use WithFileUploads;

    // Поля создания товара
    public string $name = '';

    public string $description = '';

    public ?int $category_id = null;

    public string $price = '';

    public array $pictures = [];

    public bool $is_popular = false;

    // Подтверждение удаления
    public ?int $deletingProductId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);
    }

    #[On('categories-updated')]
    public function refreshCategories(): void
    {
        // Вызовет повторный рендер компонента и обновит список категорий
    }

    public function removeTempPicture(int $index): void
    {
        if (isset($this->pictures[$index])) {
            unset($this->pictures[$index]);
            $this->pictures = array_values($this->pictures);
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|min:2|max:150',
            'description' => 'nullable|string|max:2000',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:1|max:10000000',
            'pictures' => 'required|array|min:1|max:10',
            'pictures.*' => 'image|mimes:jpg,jpeg,png,webp|max:20480',
            'is_popular' => 'boolean',
        ], [
            'name.required' => 'Введите название товара.',
            'name.min' => 'Название должно содержать минимум 2 символа.',
            'category_id.required' => 'Выберите категорию.',
            'category_id.exists' => 'Выбранная категория не найдена.',
            'price.required' => 'Укажите цену товара.',
            'price.integer' => 'Цена должна быть целым числом в рублях.',
            'price.min' => 'Цена должна быть больше 0.',
            'pictures.required' => 'Загрузите хотя бы одно фото товара.',
            'pictures.min' => 'Загрузите хотя бы одно фото товара.',
            'pictures.max' => 'Можно загрузить не более 10 фотографий.',
            'pictures.*.image' => 'Каждый файл должен быть изображением.',
            'pictures.*.mimes' => 'Допустимые форматы: JPG, PNG или WebP.',
            'pictures.*.max' => 'Максимальный размер каждого фото — 20 МБ.',
        ]);

        $storedPaths = [];
        foreach ($this->pictures as $photo) {
            $storedPaths[] = ImageStorage::store($photo, 'products');
        }

        Product::create([
            'category_id' => $this->category_id,
            'name' => trim($this->name),
            'slug' => Str::slug($this->name),
            'description' => trim($this->description) ?: null,
            'price' => (int) $this->price,
            'pictures' => $storedPaths,
            'is_popular' => $this->is_popular,
        ]);

        $this->reset(['name', 'description', 'category_id', 'price', 'pictures', 'is_popular']);
        session()->flash('product_message', 'Товар успешно добавлен.');
    }

    public function togglePopular(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update([
            'is_popular' => ! $product->is_popular,
        ]);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingProductId = $id;
    }

    public function cancelDelete(): void
    {
        $this->deletingProductId = null;
    }

    public function deleteProduct(): void
    {
        if (! $this->deletingProductId) {
            return;
        }

        $product = Product::findOrFail($this->deletingProductId);

        foreach ($product->pictures ?? [] as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $product->delete();

        $this->deletingProductId = null;
        session()->flash('product_message', 'Товар удалён.');
    }

    public function render()
    {
        return view('livewire.product-manage', [
            'categories' => Category::orderBy('name')->get(),
            'products' => Product::with('category')->latest()->get(),
        ]);
    }
}
