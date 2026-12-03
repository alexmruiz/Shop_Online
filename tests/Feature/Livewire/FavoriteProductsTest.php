<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Product\FavoriteProducts;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FavoriteProductsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_favorite_product_can_be_added_to_the_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'stock' => 5,
            'reserved_stock' => 0,
        ]);
        $user->favoriteProducts()->attach($product);

        Livewire::actingAs($user)
            ->test(FavoriteProducts::class)
            ->call('addToCart', $product->id);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }
}
