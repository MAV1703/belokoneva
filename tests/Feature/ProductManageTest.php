<?php

namespace Tests\Feature;

use App\Livewire\ProductManage;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductManageTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_saves_multiple_pictures(): void
    {
        Storage::fake('public');
        $category = Category::create(['name' => 'Букеты', 'slug' => 'bouquets']);

        $this->actingAs(User::factory()->create(['status' => 'admin']));

        Livewire::test(ProductManage::class)
            ->set('name', 'Букет Тюльпаны')
            ->set('category_id', $category->id)
            ->set('price', '2490')
            ->set('pictures', [
                UploadedFile::fake()->image('one.jpg'),
                UploadedFile::fake()->image('two.png'),
                UploadedFile::fake()->image('three.webp'),
            ])
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::firstOrFail();
        $this->assertCount(3, $product->pictures);

        foreach ($product->pictures as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_update_product_appends_multiple_pictures(): void
    {
        Storage::fake('public');
        $category = Category::create(['name' => 'Букеты', 'slug' => 'bouquets']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Букет',
            'slug' => 'bouquet',
            'price' => 1000,
            'pictures' => ['products/existing.jpg'],
        ]);
        Storage::disk('public')->put('products/existing.jpg', 'x');

        $this->actingAs(User::factory()->create(['status' => 'admin']));

        Livewire::test(ProductManage::class)
            ->call('openEdit', $product->id)
            ->set('editingPictures', [
                UploadedFile::fake()->image('one.jpg'),
                UploadedFile::fake()->image('two.jpg'),
            ])
            ->call('updateProduct')
            ->assertHasNoErrors();

        $this->assertCount(3, $product->fresh()->pictures);
    }
}
