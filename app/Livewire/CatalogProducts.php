<?php

namespace App\Livewire;

use App\Livewire\Concerns\ManagesProductActions;
use App\Models\Category;
use App\Models\Product;
use App\Support\Cart;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogProducts extends Component
{
    use ManagesProductActions;
    use WithPagination;

    public $categoryId = null;

    public int $perPage = 10;

    public function mount(?Category $category = null): void
    {
        $this->categoryId = $category?->id;
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // Перерендер карточек с актуальным количеством в корзине
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
        $this->perPage = 10;
    }

    public function loadMore(): void
    {
        $this->resetPage();
        $this->perPage += 10;
    }

    public function addToCart(int $productId): void
    {
        Cart::add(Product::findOrFail($productId));
        $this->dispatch('cart-updated');
    }

    public function changeQuantity(int $productId, int $delta): void
    {
        Cart::change(Product::findOrFail($productId), $delta);
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.catalog-products', [
            'categories' => Category::orderBy('name')->get(),
            'currentCategory' => $this->categoryId ? Category::find($this->categoryId) : null,
            'isAdmin' => auth()->user()?->status === 'admin',
            'cartQuantities' => Cart::quantities(),
            'products' => Product::with('category')
                ->when($this->categoryId, fn ($query) => $query->where('category_id', $this->categoryId))
                ->latest()
                ->paginate($this->perPage),
        ]);
    }
}
