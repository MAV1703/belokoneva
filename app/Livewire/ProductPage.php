<?php

namespace App\Livewire;

use App\Models\Feedback;
use App\Models\Product;
use App\Support\Cart;
use Livewire\Component;

class ProductPage extends Component
{
    public Product $product;

    public int $rating = 5;

    public ?string $reviewerName = null;

    public ?string $reviewText = null;

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    public function addToCart(): void
    {
        Cart::add($this->product);
        $this->dispatch('cart-updated');
    }

    public function changeQuantity(int $delta): void
    {
        Cart::change($this->product, $delta);
        $this->dispatch('cart-updated');
    }

    public function submitReview(): void
    {
        $validated = $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'reviewerName' => 'required|string|min:2|max:150',
            'reviewText' => 'required|string|min:5|max:2000',
        ], [
            'rating.required' => 'Поставьте оценку.',
            'reviewerName.required' => 'Укажите ваше имя.',
            'reviewText.required' => 'Напишите текст отзыва.',
            'reviewText.min' => 'Отзыв слишком короткий.',
        ]);

        Feedback::create([
            'product_id' => $this->product->id,
            'name' => $validated['reviewerName'],
            'text' => $validated['reviewText'],
            'rating' => $validated['rating'],
        ]);

        $this->reset(['reviewerName', 'reviewText']);
        $this->rating = 5;

        session()->flash('review_message', 'Отзыв добавлен. Спасибо!');
    }

    public function deleteReview(int $feedbackId): void
    {
        if (auth()->user()?->status !== 'admin') {
            abort(403);
        }

        Feedback::where('product_id', $this->product->id)
            ->where('id', $feedbackId)
            ->delete();
    }

    public function render()
    {
        return view('livewire.product-page', [
            'pictures' => $this->product->pictures ?? [],
            'feedbacks' => $this->product->feedbacks()->latest()->limit(3)->get(),
            'avgRating' => (float) $this->product->feedbacks()->avg('rating'),
            'feedbacksCount' => $this->product->feedbacks()->count(),
            'isAdmin' => auth()->user()?->status === 'admin',
            'cartQuantity' => Cart::quantity($this->product),
        ]);
    }
}
