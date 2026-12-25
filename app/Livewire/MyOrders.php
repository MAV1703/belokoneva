<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Collection;
use Livewire\Component;

class MyOrders extends Component
{
    public ?string $lookupName = null;

    public ?string $lookupPhone = null;

    public bool $searched = false;

    public function findOrders(): void
    {
        $this->validate([
            'lookupName' => 'required|string|min:2|max:150',
            'lookupPhone' => 'required|string|min:10|max:20',
        ], [
            'lookupName.required' => 'Укажите имя, указанное в заказе.',
            'lookupPhone.required' => 'Укажите номер телефона, указанный в заказе.',
        ]);

        $this->searched = true;
    }

    public function render()
    {
        /** @var Collection<int, Order> $orders */
        $orders = collect();
        // Автосозданные «гости» корзины без оформленного заказа не считаем
        // авторизованными — для них показываем поиск по имени и телефону.
        $user = auth()->user();
        $authorized = $user !== null && (filled($user->email) || $user->registered_at !== null);

        if ($authorized) {
            $orders = Order::with('items.product')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        } elseif ($this->searched) {
            $orders = Order::with('items.product')
                ->where('name', trim((string) $this->lookupName))
                ->where('phone', trim((string) $this->lookupPhone))
                ->latest()
                ->get();
        }

        return view('livewire.my-orders', [
            'orders' => $orders,
            'authorized' => $authorized,
        ]);
    }
}
