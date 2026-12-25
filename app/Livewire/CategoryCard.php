<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class CategoryCard extends Component
{
    public int $categoryId;

    public function mount(Category $category): void
    {
        $this->categoryId = $category->id;
    }

    public function render()
    {
        return view('livewire.category-card', [
            'category' => Category::findOrFail($this->categoryId),
        ]);
    }
}
