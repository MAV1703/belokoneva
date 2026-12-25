<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\Cart;
use App\Support\MaxNotifier;
use Livewire\Attributes\On;
use Livewire\Component;
use Zaynasheff\Georus\Models\City;

class BasketPage extends Component
{
    public ?string $customerName = null;

    public ?string $phone = null;

    public ?string $city = null;

    public ?int $cityId = null;

    public ?string $cityQuery = null;

    public bool $agreeOffer = false;

    public bool $agreePrivacy = false;

    public array $cityResults = [];

    /**
     * Товары, ожидающие удаления: product_id => unix-время дедлайна.
     */
    public array $pendingRemovals = [];

    public function updatedCityQuery(): void
    {
        // Выбор города из списка тоже меняет cityQuery — не сбрасываем выбор
        if ($this->city !== null && $this->cityQuery === $this->city) {
            return;
        }

        // Любой новый ввод сбрасывает выбранный город — нужно выбрать заново
        $this->city = null;
        $this->cityId = null;

        $this->searchCities($this->cityQuery);
    }

    public function selectCity(int $id): void
    {
        $city = City::find($id);

        if (! $city) {
            return;
        }

        $this->cityId = $city->id;
        $this->city = $city->title;
        $this->cityQuery = $city->title;
        $this->cityResults = [];
    }

    public function searchCities(?string $query): void
    {
        $query = trim($query ?? '');

        $this->cityResults = $query === ''
            ? []
            : City::query()
                ->where('title', 'like', "%{$query}%")
                ->orderBy('title')
                ->limit(20)
                ->get(['id', 'title'])
                ->map(fn (City $city) => ['id' => $city->id, 'text' => $city->title])
                ->all();
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // Повторный рендер с актуальным содержимым корзины
    }

    public function changeQuantity(int $productId, int $delta): void
    {
        $product = Product::findOrFail($productId);

        if ($delta < 0 && Cart::quantity($product) + $delta <= 0) {
            $this->markForRemoval($productId);

            return;
        }

        Cart::change($product, $delta);
        $this->dispatch('cart-updated');
    }

    public function removeItem(int $productId): void
    {
        $this->markForRemoval($productId);
    }

    protected function markForRemoval(int $productId): void
    {
        $this->pendingRemovals[$productId] = now()->addSeconds(5)->getTimestamp();
    }

    public function restoreItem(int $productId): void
    {
        unset($this->pendingRemovals[$productId]);
    }

    public function confirmRemove(int $productId, int $timestamp): void
    {
        if (($this->pendingRemovals[$productId] ?? null) !== $timestamp) {
            return;
        }

        $product = Product::find($productId);

        if ($product) {
            Cart::remove($product);
        }

        unset($this->pendingRemovals[$productId]);
        $this->dispatch('cart-updated');
    }

    public function submitOrder(): void
    {
        $items = Cart::items()->filter(fn ($item) => $item->product !== null);

        if ($items->isEmpty()) {
            return;
        }

        $validated = $this->validate([
            'customerName' => 'required|string|min:2|max:150',
            'phone' => ['required', 'string', 'regex:/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/'],
            'cityId' => 'required|integer',
            'agreeOffer' => 'accepted',
            'agreePrivacy' => 'accepted',
        ], [
            'customerName.required' => 'Укажите ваше имя.',
            'customerName.min' => 'Имя должно содержать минимум 2 символа.',
            'customerName.max' => 'Имя слишком длинное.',
            'phone.required' => 'Укажите номер телефона.',
            'phone.regex' => 'Введите 10 цифр номера телефона.',
            'cityId.required' => 'Выберите город.',
            'agreeOffer.accepted' => 'Необходимо согласие с условиями публичной оферты.',
            'agreePrivacy.accepted' => 'Необходимо согласие с политикой конфиденциальности.',
        ]);

        $order = Order::create([
            'user_id' => auth()->id(),
            'name' => $validated['customerName'],
            'phone' => $validated['phone'],
            'delivery_city' => $this->city,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'amount' => $item->quantity,
            ]);
        }

        $order->load('items.product');
        MaxNotifier::notifyNewOrder($order);

        // Регистрация/авторизация по данным заказа
        $user = auth()->user();
        if ($user && ($user->name !== $validated['customerName'] || $user->registered_at === null)) {
            $user->name = $validated['customerName'];
            $user->registered_at ??= now();
            $user->save();

            $this->dispatch('profile-updated', name: $user->name);
        }

        Cart::clear();
        $this->pendingRemovals = [];

        $this->reset(['customerName', 'phone', 'city', 'cityId', 'cityQuery', 'agreeOffer', 'agreePrivacy']);
        $this->cityResults = [];

        $this->dispatch('cart-updated');
        $this->dispatch('basket-order-submitted');

        session()->flash('order_message', 'Заявка отправлена! Мы свяжемся с вами для подтверждения заказа.');
    }

    public function render()
    {
        $items = Cart::items();
        $active = $items->reject(
            fn ($item) => isset($this->pendingRemovals[$item->product_id])
        );

        return view('livewire.basket-page', [
            'items' => $items,
            'totalQty' => $active->sum('quantity'),
            'total' => $active->sum(
                fn ($item) => ($item->product?->price ?? 0) * $item->quantity
            ),
        ]);
    }
}
