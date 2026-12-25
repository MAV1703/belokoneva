<?php

namespace App\Support;

use App\Models\Basket;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Cart
{
    /**
     * Текущий пользователь корзины. Для гостя находит или создаёт
     * запись по session_id и выполняет вход под ней.
     */
    public static function user(): User
    {
        if ($user = auth()->user()) {
            return $user;
        }

        $user = User::firstOrCreate(
            ['session_id' => session()->getId()],
            ['name' => 'Гость', 'status' => 'client']
        );

        Auth::login($user);

        return $user;
    }

    /**
     * Пользователь корзины без создания записи (для отображения).
     */
    public static function findUser(): ?User
    {
        return auth()->user()
            ?? User::where('session_id', session()->getId())->first();
    }

    /**
     * Позиции корзины текущего пользователя (с товаром и категорией).
     */
    public static function items(): Collection
    {
        $user = static::findUser();

        if (! $user) {
            return collect();
        }

        return Basket::with('product.category')
            ->where('user_id', $user->id)
            ->get();
    }

    /**
     * Мапа product_id => quantity для текущего пользователя.
     */
    public static function quantities(): array
    {
        return static::items()
            ->mapWithKeys(fn (Basket $item) => [$item->product_id => $item->quantity])
            ->all();
    }

    /**
     * Количество конкретного товара в корзине.
     */
    public static function quantity(Product $product): int
    {
        $user = static::findUser();

        if (! $user) {
            return 0;
        }

        return (int) Basket::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->value('quantity');
    }

    /**
     * Количество наименований в корзине.
     */
    public static function count(): int
    {
        $user = static::findUser();

        return $user ? Basket::where('user_id', $user->id)->count() : 0;
    }

    /**
     * Общая сумма корзины.
     */
    public static function total(): int
    {
        return (int) static::items()->sum(
            fn (Basket $item) => ($item->product?->price ?? 0) * $item->quantity
        );
    }

    /**
     * Удаляет товар из корзины полностью.
     */
    public static function remove(Product $product): void
    {
        $user = static::findUser();

        if (! $user) {
            return;
        }

        Basket::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->delete();
    }

    /**
     * Полностью очищает корзину пользователя.
     */
    public static function clear(): void
    {
        $user = static::findUser();

        if (! $user) {
            return;
        }

        Basket::where('user_id', $user->id)->delete();
    }

    /**
     * Добавляет товар в корзину (создаёт строку при отсутствии).
     */
    public static function add(Product $product): void
    {
        static::change($product, 1);
    }

    /**
     * Изменяет количество товара на delta. При нуле строка удаляется.
     */
    public static function change(Product $product, int $delta): void
    {
        $user = static::user();

        $item = Basket::firstOrNew([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $quantity = ($item->quantity ?? 0) + $delta;

        if ($quantity <= 0) {
            if ($item->exists) {
                $item->delete();
            }

            return;
        }

        $item->quantity = $quantity;
        $item->save();
    }
}
