<?php

namespace App\Livewire\Product;

use App\Enums\Currency;
use App\Facades\Cart as CartFacade;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Repositories\ProductRepository;
use App\Services\CartService;
use App\Services\CurrencyConverterService;
use App\Services\CurrencyFormatService;
use App\Services\ProductService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Home')]
class ProductCatalog extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    // Propiedades de la clase
    public string $search = '';
    public int $cant = 15;
    public array $cartItems = [];
    public int $total = 0;
    public ?int $selectedCategory = null;
    public int $countItems = 0;
    public array $currencies = [];

    private ?CartService $cartService = null;
    private ?ProductService $productService = null;

    public string $currencyUser = Currency::EUR->value;


    #[Computed()] // Obtiene todas las categorías
    public function categories()
    {
        return Cache::rememberForever('categories', function () {
            return Category::all();
        });
    }

    public function mount(ProductService $productService, CartService $cartService)
    {
        $this->productService = $productService;
        $this->cartService = $cartService;

        $this->dispatch('update-breadcrumbs', [
            ['name' => 'Home', 'url' => null],
        ]);

        if (Product::count() === 0) {
            $this->productService->importProducts();
        }

        $this->currencyUser = Auth::user()?->currency->value ?? Currency::EUR->value;
    }

    /**
     * Obtiene o crea un carrito pendiente para el usuario autenticado.
     * @return \App\Models\Cart|null
     */
    public function getOrCreatePendingCart()
    {
        return CartFacade::getOrCreatePendingCart(); //Retornar el carrito
    }

    /**
     * Agrega un producto al carrito y actualiza la vista del carrito
     * @param mixed $productId
     * @return void
     */
    public function addToCart($productId): void
    {
        CartFacade::addToCart($productId); // Utiliza la fachada para agregar al carrito
        $this->updateCart(); // Actualizar la vista del carrito
        $this->dispatch('product-add', id: $productId);
    }

    /**
     * Summary of updateCart
     * @return void
     */
    public function updateCart()
    {
        // Carga los datos actuales del carrito utilizando la fachada
        $cartData = CartFacade::loadCart();
        $this->cartItems = $cartData['items'];
        $this->total = $cartData['total'];
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'selectedCategory']);
        $this->resetPage();
    }


    #[Layout('components.layouts.app_public')]
    public function render(ProductRepository $repository, CartService $cartService, CurrencyConverterService $converter, CurrencyFormatService $format)
    {
        if (!$this->cartService) {
            $this->cartService = $cartService;
        }

        $products = $repository->searchAndFilter(
            $this->search,
            $this->selectedCategory,
            $this->cant
        );

        $currency = Currency::from($this->currencyUser);

        $products->getCollection()->transform(
            function (Product $product) use ($currency, $converter, $format): Product {
                $product->available_stock = $product->stock - $product->reserved_stock;

                $amount = $currency === Currency::EUR
                    ? (string) $product->price
                    : $converter->convertFromEur($currency, (string) $product->price);

                $product->formatPrice = $format->formatMoney($currency, $amount);

                return $product;
            }
        );
        
        $favoriteIds = Auth::check() ? Auth::user()->favoriteProducts()->pluck('products.id')->all() : [];

        $cart = Auth::user() ? $this->cartService->getOrCreatePendingCart() : null;

        if ($cart) {
            $this->countItems = $cart->cartItems()->count();
            $this->total = $cart->cartItems()->sum('quantity');
        }

        return view('livewire.product.product-catalog', [
            'products' => $products,
            'categories' => $repository->getAllCategories(),
            'favoriteIds' => $favoriteIds
        ]);
    }

    public function toggleFavorite(int $productId): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            $this->redirectRoute('login', navigate: true);
            return;
        }

        // findOrFail respeta tu ActiveProductScope: no se pueden marcar productos inactivos o inexistentes
        $product = Product::findOrFail($productId);

        $user->favoriteProducts()->toggle($product->id);
    }

    #[On('currencyuser-updated')]
    public function listenCurrencyUser(string $currency)
    {
        $this->currencyUser = Currency::from($currency)->value;
    }
}
