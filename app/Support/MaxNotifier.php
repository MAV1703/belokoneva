<?php

namespace App\Support;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MaxNotifier
{
    /**
     * Отправляет уведомление о новом заказе всем админам с привязанным max_id.
     */
    public static function notifyNewOrder(Order $order): void
    {
        $token = config('services.max.bot_token');

        if (! $token) {
            return;
        }

        $admins = User::where('status', 'admin')
            ->whereNotNull('max_id')
            ->get();

        if ($admins->isEmpty()) {
            return;
        }

        $total = number_format($order->total(), 0, ',', ' ');

        $text = "Новый заказ на сайте!\n"
            ."{$order->name}, {$order->phone}\n"
            ."Сумма заказа: {$total} ₽\n"
            .'Ссылка на заказы: '.route('admin.orders');

        foreach ($admins as $admin) {
            try {
                $response = Http::withHeaders(['Authorization' => $token])
                    ->withOptions(['verify' => resource_path('certs/ca-bundle.pem')])
                    ->post("https://platform-api2.max.ru/messages?user_id={$admin->max_id}", [
                        'text' => $text,
                    ]);

                if (! $response->successful()) {
                    Log::warning('Max notification failed', [
                        'order_id' => $order->id,
                        'max_id' => $admin->max_id,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Max notification failed', [
                    'order_id' => $order->id,
                    'max_id' => $admin->max_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
