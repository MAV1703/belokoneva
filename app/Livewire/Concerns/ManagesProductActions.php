<?php

namespace App\Livewire\Concerns;

use App\Models\Product;
use Livewire\Attributes\On;

trait ManagesProductActions
{
    public ?int $deletingProductId = null;

    public function editProduct(int $id): void
    {
        $this->dispatch('edit-product', productId: $id);
    }

    public function noop(): void
    {
        // Пустая область кнопок на карточке: предотвращает переход на страницу товара
    }

    public function openProduct(int $id): void
    {
        $product = Product::findOrFail($id);

        $this->redirect(route('product.show', $product->slug), navigate: true);
    }

    public function confirmDeleteProduct(int $id): void
    {
        $this->deletingProductId = $id;
    }

    public function cancelDeleteProduct(): void
    {
        $this->deletingProductId = null;
    }

    public function deleteProduct(): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);

        if (! $this->deletingProductId) {
            return;
        }

        $product = Product::findOrFail($this->deletingProductId);
        $product->deleteImages();
        $product->delete();

        $this->deletingProductId = null;
        $this->dispatch('products-changed');
        session()->flash('product_message', 'Товар удалён.');
    }

    #[On('products-changed')]
    public function refreshProducts(): void
    {
        // Просто вызывает повторный рендер компонента
    }
}
