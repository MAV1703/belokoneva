<?php

namespace App\Livewire;

use App\Models\Category;
use App\Support\ImageStorage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class CategoryManage extends Component
{
    use WithFileUploads;

    // Поля создания категории
    #[Validate('required|string|min:2|max:100')]
    public string $name = '';

    #[Validate('required|image|mimes:jpg,jpeg,png,webp|max:20480')]
    public $image;

    // Поля модального окна редактирования
    public ?int $editingCategoryId = null;

    public string $editingName = '';

    public ?string $existingImage = null;

    public $editingImage;

    // Модальное окно подтверждения удаления
    public ?int $deletingCategoryId = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|min:2|max:100',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'name.required' => 'Введите название категории.',
            'name.min' => 'Название должно содержать минимум 2 символа.',
            'image.required' => 'Загрузите обложку категории.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG или WebP.',
            'image.max' => 'Максимальный размер файла — 20 МБ.',
        ]);

        $path = ImageStorage::store($this->image, 'categories');

        Category::create([
            'name' => trim($this->name),
            'slug' => Str::slug($this->name),
            'image' => $path,
        ]);

        $this->reset(['name', 'image']);
        $this->dispatch('categories-updated');
        session()->flash('category_message', 'Категория успешно добавлена.');
    }

    public function removeTempImage(): void
    {
        $this->reset('image');
    }

    public function openEdit(int $id): void
    {
        $this->resetErrorBag();
        $category = Category::findOrFail($id);

        $this->editingCategoryId = $category->id;
        $this->editingName = $category->name;
        $this->existingImage = $category->image;
        $this->editingImage = null;
    }

    public function updateCategory(): void
    {
        $this->validate([
            'editingName' => 'required|string|min:2|max:100',
            'editingImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'editingName.required' => 'Введите название категории.',
            'editingName.min' => 'Название должно содержать минимум 2 символа.',
            'editingImage.image' => 'Файл должен быть изображением.',
            'editingImage.mimes' => 'Допустимые форматы: JPG, PNG или WebP.',
            'editingImage.max' => 'Максимальный размер файла — 20 МБ.',
        ]);

        $category = Category::findOrFail($this->editingCategoryId);
        $imagePath = $category->image;

        if ($this->editingImage) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $imagePath = ImageStorage::store($this->editingImage, 'categories');
        }

        $category->update([
            'name' => trim($this->editingName),
            'image' => $imagePath,
        ]);

        $this->closeEdit();
        $this->dispatch('categories-updated');
        session()->flash('category_message', 'Категория обновлена.');
    }

    public function closeEdit(): void
    {
        $this->reset(['editingCategoryId', 'editingName', 'existingImage', 'editingImage']);
        $this->resetErrorBag();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingCategoryId = $id;
    }

    public function cancelDelete(): void
    {
        $this->deletingCategoryId = null;
    }

    public function deleteCategory(): void
    {
        if (! $this->deletingCategoryId) {
            return;
        }

        $category = Category::findOrFail($this->deletingCategoryId);

        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        $this->deletingCategoryId = null;
        $this->dispatch('categories-updated');
        session()->flash('category_message', 'Категория удалена.');
    }

    public function render()
    {
        return view('livewire.category-manage', [
            'categories' => Category::latest()->get(),
        ]);
    }
}
