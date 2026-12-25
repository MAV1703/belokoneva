<?php

namespace App\Livewire;

use App\Livewire\Concerns\ManagesProductActions;
use App\Models\Product;
use App\Support\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

class PopularProducts extends Component
{
    use ManagesProductActions;

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // Перерендер карточек с актуальным количеством в корзине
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
        return view('livewire.popular-products', [
            'products' => Product::where('is_popular', true)->latest()->get(),
            'isAdmin' => auth()->user()?->status === 'admin',
            'cartQuantities' => Cart::quantities(),
        ]);
    }
}
