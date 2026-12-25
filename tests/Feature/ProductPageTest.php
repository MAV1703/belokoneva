<?php

namespace Tests\Feature;

use App\Livewire\ProductPage;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Product;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(): Product
    {
        $category = Category::create(['name' => 'Букеты', 'slug' => 'bouquets']);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Букет Розы',
            'price' => 3000,
            'pictures' => [],
        ]);
    }

    public function test_guest_can_add_review(): void
    {
        $product = $this->makeProduct();

        Livewire::test(ProductPage::class, ['product' => $product])
            ->set('rating', 4)
            ->set('reviewerName', 'Ольга')
            ->set('reviewText', 'Очень красивый букет, спасибо!')
            ->call('submitReview')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('feedbacks', [
            'product_id' => $product->id,
            'name' => 'Ольга',
            'rating' => 4,
        ]);
    }

    public function test_admin_can_delete_review(): void
    {
        $product = $this->makeProduct();
        $feedback = Feedback::create([
            'product_id' => $product->id,
            'name' => 'Иван',
            'text' => 'Хорошо',
            'rating' => 5,
        ]);

        $admin = User::create(['name' => 'Админ', 'status' => 'admin']);

        Livewire::actingAs($admin)
            ->test(ProductPage::class, ['product' => $product])
            ->call('deleteReview', $feedback->id);

        $this->assertDatabaseMissing('feedbacks', ['id' => $feedback->id]);
    }

    public function test_non_admin_cannot_delete_review(): void
    {
        $product = $this->makeProduct();
        $feedback = Feedback::create([
            'product_id' => $product->id,
            'name' => 'Иван',
            'text' => 'Хорошо',
            'rating' => 5,
        ]);

        $user = User::create(['name' => 'Клиент', 'status' => 'client']);

        Livewire::actingAs($user)
            ->test(ProductPage::class, ['product' => $product])
            ->call('deleteReview', $feedback->id)
            ->assertForbidden();

        $this->assertDatabaseHas('feedbacks', ['id' => $feedback->id]);
    }

    public function test_add_to_cart_dispatches_update(): void
    {
        $product = $this->makeProduct();

        Livewire::test(ProductPage::class, ['product' => $product])
            ->call('addToCart')
            ->assertDispatched('cart-updated');

        $this->assertSame(1, Cart::quantity($product));
    }
}
