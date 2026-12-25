<?php

namespace App\Livewire;

use App\Support\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    public bool $compact = false;

    #[On('cart-updated')]
    public function refreshBadge(): void
    {
        // Повторный рендер компонента с актуальным количеством
    }

    public function render()
    {
        return view('livewire.cart-badge', [
            'count' => Cart::count(),
        ]);
    }
}
