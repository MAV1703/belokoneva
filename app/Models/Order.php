<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'delivery_city',
        'production_deadline',
        'tracking_number',
    ];

    protected function casts(): array
    {
        return [
            'production_deadline' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Сумма заказа.
     */
    public function total(): int
    {
        return (int) $this->items->sum(
            fn (OrderItem $item) => ($item->product?->price ?? 0) * $item->amount
        );
    }
}
