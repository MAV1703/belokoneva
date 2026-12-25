<?php

namespace App\Livewire;

use App\Models\Product;
use App\Support\Cart;

class RandomProducts extends PopularProducts
{
    public function render()
    {
        return view('livewire.random-products', [
            'products' => Product::inRandomOrder()->limit(10)->get(),
            'isAdmin' => auth()->user()?->status === 'admin',
            'cartQuantities' => Cart::quantities(),
        ]);
    }
}
