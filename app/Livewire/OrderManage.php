<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrderManage extends Component
{
    /**
     * Черновики полей заказа: deadlines[order_id], tracking[order_id].
     */
    public array $deadlines = [];

    public array $trackingNumbers = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);
    }

    public function saveOrder(int $orderId): void
    {
        abort_unless(auth()->user()?->status === 'admin', 403);

        $order = Order::findOrFail($orderId);

        $deadline = trim((string) ($this->deadlines[$orderId] ?? ''));
        $tracking = trim((string) ($this->trackingNumbers[$orderId] ?? ''));

        $deadlineDb = null;
        if ($deadline !== '') {
            if (! preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $deadline, $m)
                || ! checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                $this->addError("deadlines.{$orderId}", 'Некорректная дата.');

                return;
            }
            $deadlineDb = "{$m[3]}-{$m[2]}-{$m[1]}";
        }

        $order->update([
            'production_deadline' => $deadlineDb,
            'tracking_number' => $tracking !== '' ? $tracking : null,
        ]);

        session()->flash('order_message', 'Заказ обновлён.');
    }

    public function render()
    {
        $orders = Order::with('items.product')->latest()->get();

        foreach ($orders as $order) {
            $this->deadlines[$order->id] ??= $order->production_deadline?->format('d.m.Y') ?? '';
            $this->trackingNumbers[$order->id] ??= $order->tracking_number ?? '';
        }

        return view('livewire.order-manage', [
            'orders' => $orders,
        ]);
    }
}
