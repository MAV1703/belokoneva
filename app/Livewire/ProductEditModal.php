<?php

namespace App\Livewire;

use App\Livewire\Concerns\ManagesProductEditing;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductEditModal extends Component
{
    use ManagesProductEditing;
    use WithFileUploads;

    #[On('edit-product')]
    public function handleEditProduct(int $productId): void
    {
        $this->openEdit($productId);
    }

    public function render()
    {
        return view('livewire.product-edit-modal', [
            'categories' => $this->editingCategories(),
        ]);
    }
}
