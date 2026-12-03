<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Product\ProductCatalog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_authenticated_users_see_the_cart_expiration_notice(): void
    {
        $this->actingAs(\App\Models\User::factory()->create());
        Product::factory()->create();

        Livewire::test(ProductCatalog::class)
            ->assertSee(__('cart.expiration_notice'));
    }

    #[Test]
    public function test_guests_do_not_see_the_cart_expiration_notice(): void
    {
        Product::factory()->create();

        Livewire::test(ProductCatalog::class)
            ->assertDontSee(__('cart.expiration_notice'));
    }

    #[Test]
    public function guests_see_one_purchase_notice_with_authentication_links(): void
    {
        $product = Product::factory()->create([
            'name' => 'Catalog test product',
            'stock' => 10,
            'reserved_stock' => 0,
        ]);

        Livewire::test(ProductCatalog::class)
            ->assertSee($product->name)
            ->assertSee(__('home.guest_purchase_notice'))
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false);
    }

    #[Test]
    public function guests_cannot_start_purchase_when_all_stock_is_reserved(): void
    {
        Product::factory()->create([
            'stock' => 5,
            'reserved_stock' => 5,
        ]);

        Livewire::test(ProductCatalog::class)
            ->assertSee(__('home.out_of_stock'))
            ->assertSee(__('home.guest_purchase_notice'));
    }

    #[Test]
    public function authenticated_users_see_favorites_and_add_to_cart_actions(): void
    {
        $user = User::factory()->create();
        Product::factory()->create([
            'stock' => 10,
            'reserved_stock' => 0,
        ]);

        Livewire::actingAs($user)->test(ProductCatalog::class)
            ->assertSee(__('home.add_to_cart'))
            ->assertSee(__('home.add_to_favorites'));
    }

    #[Test]
    public function clear_filters_resets_search_and_category(): void
    {
        Product::factory()->create();

        Livewire::test(ProductCatalog::class)
            ->set('search', 'camera')
            ->set('selectedCategory', 1)
            ->call('clearFilters')
            ->assertSet('search', '')
            ->assertSet('selectedCategory', null);
    }

    #[Test]
    public function test_catalog_still_renders_when_product_import_api_is_unavailable(): void
    {
        Http::fake([
            'api.escuelajs.co/*' => Http::failedConnection('Could not resolve host'),
        ]);

        Livewire::test(ProductCatalog::class)
            ->assertStatus(200)
            ->assertSee(__('home.no_products'));
    }

    #[Test]
    public function toggle_anade_y_quita_un_favorito(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        Livewire::actingAs($user)->test(ProductCatalog::class)
            ->call('toggleFavorite', $product->id);
        $this->assertDatabaseHas('favorite_products', ['user_id' => $user->id, 'product_id' => $product->id]);

        Livewire::actingAs($user)->test(ProductCatalog::class)
            ->call('toggleFavorite', $product->id);
        $this->assertDatabaseMissing('favorite_products', ['user_id' => $user->id, 'product_id' => $product->id]);
    }

    #[Test]
    public function test_cannot_favorite_an_inactive_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => false]);

        $this->expectException(ModelNotFoundException::class);

        Livewire::actingAs($user)->test(ProductCatalog::class)
            ->call('toggleFavorite', $product->id);
    }
}
