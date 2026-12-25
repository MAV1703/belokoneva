<?php

namespace Tests\Feature;

use App\Livewire\BasketPage;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class BasketPageTmpTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders(): void
    {
        Livewire::test(BasketPage::class)
            ->set('cityQuery', 'моск')
            ->call('searchCities', 'моск')
            ->set('cityId', 1)
            ->set('city', 'Москва')
            ->assertStatus(200);
    }

    public function test_submit_order_requires_full_phone(): void
    {
        $category = Category::create(['name' => 'Букеты', 'slug' => 'bouquets']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Букет',
            'slug' => 'bouquet',
            'price' => 1000,
            'pictures' => [],
        ]);

        Cart::add($product);

        Livewire::test(BasketPage::class)
            ->set('customerName', 'Иван')
            ->set('phone', '+7(999)123-45')
            ->set('cityId', 1)
            ->set('city', 'Москва')
            ->set('agreeOffer', true)
            ->set('agreePrivacy', true)
            ->call('submitOrder')
            ->assertHasErrors('phone');

        $this->assertSame(0, Order::count());
    }

    public function test_submit_order_creates_order_items_and_notifies_max(): void
    {
        Http::fake([
            'platform-api2.max.ru/*' => Http::response(['message' => ['body' => ['mid' => 'x']]]),
        ]);
        config(['services.max.bot_token' => 'test-token']);

        User::create(['name' => 'Админ', 'status' => 'admin', 'max_id' => 555]);

        $category = Category::create(['name' => 'Букеты', 'slug' => 'bouquets']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Букет',
            'slug' => 'bouquet',
            'price' => 1000,
            'pictures' => [],
        ]);

        Cart::add($product);
        Cart::change($product, 1);

        Livewire::test(BasketPage::class)
            ->set('customerName', 'Иван')
            ->set('phone', '+7(999)123-45-67')
            ->set('cityId', 1)
            ->set('city', 'Москва')
            ->set('agreeOffer', true)
            ->set('agreePrivacy', true)
            ->call('submitOrder')
            ->assertStatus(200);

        $order = Order::firstOrFail();
        $this->assertSame('Иван', $order->name);
        $this->assertSame('+7(999)123-45-67', $order->phone);
        $this->assertSame('Москва', $order->delivery_city);

        $item = OrderItem::firstOrFail();
        $this->assertSame($order->id, $item->order_id);
        $this->assertSame($product->id, $item->product_id);
        $this->assertSame(2, $item->amount);

        $this->assertTrue(Cart::items()->isEmpty());

        Http::assertSent(fn ($request) => str_contains($request->url(), 'platform-api2.max.ru/messages')
            && str_contains($request->url(), 'user_id=555')
            && str_contains($request['text'], 'Иван')
            && str_contains($request['text'], '2 000')
        );
    }
}
