<div class="mt-4 mb-4">
    <x-card-public cardTitle="{{ __('home.explore_products') }}">
        @auth
            <div class="alert alert-info alert-dismissible fade show" role="status">
                <span>
                    <i class="bi bi-clock me-1" aria-hidden="true"></i>
                    {{ __('cart.expiration_notice') }}
                </span>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="{{ __('actions.close') }}"
                ></button>
            </div>
        @endauth

        <div class="row g-3 align-items-end">
            <div class="col-12 col-lg-6">
                <label for="product-search" class="form-label small fw-semibold mb-1">
                    {{ __('home.search_products') }}
                </label>
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="fas fa-search"></i></span>
                    <input
                        id="product-search"
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        class="form-control"
                        placeholder="{{ __('home.search_placeholder') }}"
                    >
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="product-category" class="form-label small fw-semibold mb-1">
                    {{ __('home.category_filter') }}
                </label>
                <select id="product-category" class="form-select" wire:model.live="selectedCategory">
                    <option value="">{{ __('home.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="product-results" class="form-label small fw-semibold mb-1">
                    {{ __('home.results_per_page') }}
                </label>
                <select id="product-results" class="form-select" wire:model.live="cant">
                    <option value="15">{{ __('home.results_15') }}</option>
                    <option value="21">{{ __('home.results_21') }}</option>
                    <option value="30">{{ __('home.results_30') }}</option>
                </select>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-sm-between gap-2 mt-3 mb-4">
            <div class="d-grid d-sm-flex">
                <button
                    type="button"
                    wire:click="clearFilters"
                    wire:loading.attr="disabled"
                    wire:target="clearFilters"
                    class="btn btn-outline-secondary"
                    @disabled($search === '' && $selectedCategory === null)
                >
                    <i class="bi bi-x-circle me-1" aria-hidden="true"></i>{{ __('home.clear_filters') }}
                </button>
            </div>

            @auth
                <div class="d-grid d-sm-flex">
                    <a href="{{ route('cart') }}"
                        wire:navigate
                        class="btn btn-warning position-relative rounded-pill px-4 py-2 shadow-sm">
                        <i class="bi bi-cart fs-5" aria-hidden="true"></i> {{ __('home.shopping_cart') }}
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $this->total }}
                        </span>
                    </a>
                </div>
            @endauth
        </div>

        @guest
            <div class="alert alert-light border d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mt-3 mb-4" role="status">
                <span>
                    <i class="bi bi-info-circle me-1 text-primary" aria-hidden="true"></i>
                    {{ __('home.guest_purchase_notice') }}
                </span>
                <span class="text-nowrap">
                    <a href="{{ route('login') }}" class="fw-semibold text-primary">{{ __('header.login') }}</a>
                    <span class="text-muted mx-1">·</span>
                    <a href="{{ route('register') }}" class="fw-semibold text-primary">{{ __('header.register') }}</a>
                </span>
            </div>
        @endguest

        <!-- Lista de productos -->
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
                    @php($isFavorite = in_array($product->id, $favoriteIds))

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

                                @auth
                                    <button
                                        type="button"
                                        wire:click="toggleFavorite({{ $product->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="toggleFavorite({{ $product->id }})"
                                        class="btn product-catalog__favorite btn-light text-danger position-absolute top-0 end-0 m-2 rounded-circle shadow-sm"
                                        aria-label="{{ $isFavorite ? __('home.remove_from_favorites') : __('home.add_to_favorites') }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                                    >
                                        <i class="bi {{ $isFavorite ? 'bi-bookmark-heart-fill' : 'bi-bookmark-heart' }}" aria-hidden="true"></i>
                                    </button>
                                @endauth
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
                                    @auth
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
                                    @endauth

                                    @guest
                                        @if ($availableStock <= 0)
                                            <button type="button" class="btn product-catalog__cart-button btn-secondary btn-sm w-100" disabled>
                                                <i class="bi bi-slash-circle me-1" aria-hidden="true"></i>{{ __('home.out_of_stock') }}
                                            </button>
                                        @endif
                                    @endguest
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

        <!-- Paginación -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </x-card-public>
</div>
