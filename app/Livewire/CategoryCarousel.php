<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class CategoryCarousel extends Component
{
    public function render()
    {
        return view('livewire.category-carousel', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
