<div class="mt-4 mb-4">
    <x-card-public cardTitle="{{ __('home.favorites') }}">
        <div class="row g-3">
            @if ($products->isEmpty())
                <div class="col-12">
                    <div class="alert alert-warning text-center w-100" role="alert">
                        {{ __('home.no_products') }}
                    </div>
                </div>
            @else
                @foreach ($products as $product)
                    @php($availableStock = $product->available_stock)

                    <div class="col-12 col-sm-6 col-lg-3">
                        <article class="card product-catalog__card h-100 border-0 rounded-4">
                            <div class="product-catalog__image position-relative">
                                <x-image-product :product="$product" class="image-product" />

                                @if ($availableStock <= 0)
                                    <span class="badge text-bg-secondary position-absolute top-0 start-0 m-2">
                                        <i class="bi bi-slash-circle me-1" aria-hidden="true"></i>{{ __('home.out_of_stock') }}
                                    </span>
                                @elseif ($availableStock <= 5)
                                    <span class="badge text-bg-warning position-absolute top-0 start-0 m-2">
                                        <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                                        {{ __('home.stock_low', ['count' => $availableStock]) }}
                                    </span>
                                @endif

                                <button
                                    type="button"
                                    wire:click="toggleFavorite({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="toggleFavorite({{ $product->id }})"
                                    class="btn product-catalog__favorite btn-light text-danger position-absolute top-0 end-0 m-2 rounded-circle shadow-sm"
                                    aria-label="{{ __('home.remove_from_favorites') }}"
                                    aria-pressed="true"
                                >
                                    <i class="bi bi-bookmark-heart-fill" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="card-body product-catalog__body d-flex flex-column text-start p-3">
                                <h5 class="card-title product-catalog__title fw-bold mb-2">{{ $product->name }}</h5>
                                <p class="card-text product-catalog__description text-muted small mb-2">
                                    {{ Str::limit($product->description, 110, '...') }}
                                </p>

                                <div class="product-catalog__price-row d-flex align-items-center justify-content-between mb-3">
                                    <span class="product-catalog__price-label">{{ __('home.price') }}</span>
                                    <span class="product-catalog__price fw-bold fs-5">{{ $product->formatPrice }}</span>
                                </div>

                                <div class="mt-auto">
                                    @if ($availableStock > 0)
                                        <button
                                            type="button"
                                            wire:click="addToCart({{ $product->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="addToCart({{ $product->id }})"
                                            class="btn product-catalog__cart-button btn-primary btn-sm w-100"
                                        >
                                            <span wire:loading.remove wire:target="addToCart({{ $product->id }})">
                                                <i class="bi bi-cart-plus me-1" aria-hidden="true"></i>{{ __('home.add_to_cart') }}
                                            </span>
                                            <span wire:loading wire:target="addToCart({{ $product->id }})">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                <span class="visually-hidden">{{ __('home.add_to_cart') }}</span>
                                            </span>
                                        </button>
                                    @else
                                        <button type="button" class="btn product-catalog__cart-button btn-secondary btn-sm w-100" disabled>
                                            <i class="bi bi-slash-circle me-1" aria-hidden="true"></i>{{ __('home.out_of_stock') }}
                                        </button>
                                    @endif
                                </div>

                                <div
                                    x-data="{ show: false, message: '' }"
                                    x-on:product-add.window="
                                        const eventDetail = Array.isArray($event.detail) ? $event.detail[0] : $event.detail;
                                        if (eventDetail.id == {{ $product->id }}) {
                                            show = true;
                                            message = '{{ __("home.added_to_cart", ["product" => $product->name]) }}';
                                            setTimeout(() => show = false, 3000);
                                        }
                                    "
                                    class="mt-2"
                                >
                                    <div x-show="show" x-transition x-cloak class="alert alert-success small py-1 px-2 mb-0" role="alert">
                                        <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i><span x-text="message"></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </x-card-public>
</div>
