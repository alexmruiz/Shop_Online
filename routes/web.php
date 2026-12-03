<?php

use App\Livewire\Cart\CartComponent;
use App\Livewire\Cart\CartConfirmed;
use App\Livewire\Cart\CheckoutForm;
use App\Livewire\Category\CategoryComponent;
use App\Livewire\Category\CategoryShow;
use App\Livewire\Client\ClientComponent;
use App\Livewire\Client\ClientShow;
use App\Livewire\Home\DashboardComponent;
use App\Livewire\Orders\MyOrders;
use App\Livewire\Product\FavoriteProducts;
use App\Livewire\Product\ProductCatalog;
use App\Livewire\Product\ProductComponent;
use App\Livewire\Product\ProductShow;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('/internal/schedule/shop', function (Request $request) {
    $providedToken = $request->bearerToken();
    $expectedToken = config('services.internal_schedule_token');

    if (
        ! is_string($providedToken)
        || ! is_string($expectedToken)
        || $providedToken === ''
        || $expectedToken === ''
        || ! hash_equals($expectedToken, $providedToken)
    ) {
        abort(Response::HTTP_FORBIDDEN);
    }

    Artisan::call('app:release-expired-cart-reservations');

    return response()->noContent();
})->middleware('throttle:5,1');

Route::post('/internal/schedule/currencies', function (Request $request) {
    $providedToken = $request->bearerToken();
    $expectedToken = config('services.internal_schedule_token');

    if (
        ! is_string($providedToken)
        || ! is_string($expectedToken)
        || $providedToken === ''
        || $expectedToken === ''
        || ! hash_equals($expectedToken, $providedToken)
    ) {
        abort(Response::HTTP_FORBIDDEN);
    }

    Artisan::call('app:get-currencies');

    return response()->noContent();
})->middleware('throttle:5,1');

Route::middleware(['locale'])->group(function () {

    Route::view('profile', 'profile')
        ->middleware(['auth'])
        ->name('profile');

    require __DIR__.'/auth.php';

    //Inicio
    Route::get('/', ProductCatalog::class)->name('start')->middleware('guest');

    //Logout
    Route::post('/logout', function () {
        Auth::logout();

        return redirect('/');
    })->name('logout');

    //Cambiar idioma
    Route::get('lang/{locale}', function ($locale) {
        if (! in_array($locale, ['es', 'en'])) {
            abort(400);
        }
        session()->put('locale', $locale);
        app()->setLocale($locale);

        return redirect()->route(auth()->check() ? 'home' : 'start');
    })->name('setLang');

    // Usuario rol: 'admin'
    Route::middleware(['auth', 'role:admin'])->group(function () {

        Route::get('/dashboard', DashboardComponent::class)->name('dashboard');
        // Categorías
        Route::get('/categorias', CategoryComponent::class)->name('category');
        Route::get('/ver_categoria/{category}', CategoryShow::class)->name('categoryShow');
        // Productos
        Route::get('/productos', ProductComponent::class)->name('product');
        Route::get('/ver_producto/{product}', ProductShow::class)->name('productShow');
        // Clientes
        Route::get('/clientes', ClientComponent::class)->name('client');
        //Descargar factura en ver clientes
        Route::get('/ver_cliente/{user}', ClientShow::class)->name('clientShow');
        //Descargar facturas(Ver clientes)
        Route::get('/invoice_downloaded/{id}', [ClientShow::class, 'downloadInvoice'])->name('downloaded.invoice');
    });

    // Usuarios autenticados rol: 'user'
    Route::middleware(['auth', 'role:user'])->group(function () {

        // Inicio clientes
        Route::get('/home', ProductCatalog::class)->name('home');

        //Cesta de la compra
        Route::get('/cesta-compra', CartComponent::class)->name('cart');

        //Checkout
        Route::get('/checkout', CheckoutForm::class)->name('checkout');

        //Confirmed
        Route::get('/pedido-corfirmado', CartConfirmed::class)->name('confirmed');

        //Descargar factura(Pedido aceptado)
        Route::get('/invoice/download', [CartConfirmed::class, 'generateInvoice'])->name('generate.invoice');

        //My Orders
        Route::get('/mis_pedidos', MyOrders::class)->name('myOrders');

        //Descargar facturas(Mis facturas)
        Route::get('/invoice/download/{id}', [MyOrders::class, 'downloadInvoice'])->name('download.invoice');

        Route::get('/productos-favoritos', FavoriteProducts::class)->name('favorites');

        //Pago cancelado
        Route::get('/checkout-cancel', function (Request $request, CheckoutService $checkoutService) {
            $cartId = $request->get('cart_id');
            $cart = Auth::user()->carts()->find($cartId);
            if (! empty($cart)) {
                $checkoutService->cancelled($cart);
            }

            return redirect()->route('home');
        })->name('checkout-cancel');

    });
});
