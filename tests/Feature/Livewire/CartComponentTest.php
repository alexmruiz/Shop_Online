<?php

namespace Tests\Feature\Livewire;

use App\Enums\CartStatus;
use App\Livewire\Cart\CartComponent;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CartComponentTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_preserves_decimal_places_in_the_cart_total(): void
    {
        $user = User::factory()->create();
        $cart = Cart::factory()->create([
            'user_id' => $user->id,
            'status' => CartStatus::PENDING,
        ]);
        $product = Product::factory()->create([
            'price' => 19.99,
            'stock' => 10,
            'reserved_stock' => 1,
        ]);
        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => '19.99',
        ]);

        Livewire::actingAs($user)
            ->test(CartComponent::class)
            ->assertSet('total', '19.99');
    }

    #[Test]
    public function it_shows_a_stock_alert_when_increasing_quantity_without_available_stock(): void
    {
        $user = User::factory()->create();
        $cart = Cart::factory()->create([
            'user_id' => $user->id,
            'status' => CartStatus::PENDING,
        ]);
        $product = Product::factory()->create([
            'stock' => 1,
            'reserved_stock' => 1,
        ]);
        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        Livewire::actingAs($user)
            ->test(CartComponent::class)
            ->call('increaseQuantity', $cartItem->id)
            ->assertHasErrors(['stock'])
            ->assertSee(__('cart.no_stock_available'));

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 1,
        ]);
    }
}
