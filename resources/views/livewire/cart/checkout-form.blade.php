<div class="mt-4 mb-4">
    <x-card-public cardTitle="{{ __('checkout.checkout') }}">
        <div>
            @if (config('services.stripe.demo_mode'))
                <div class="checkout-demo-alert alert alert-dismissible fade show d-flex gap-3 align-items-start" role="note">
                    <span class="checkout-demo-alert__icon" aria-hidden="true">
                        <i class="bi bi-credit-card-2-front"></i>
                    </span>

                    <div class="pe-3">
                        <strong class="d-block mb-1">{{ __('checkout.demo_title') }}</strong>
                        <p class="mb-2">{{ __('checkout.demo_description') }}</p>

                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <code class="checkout-demo-alert__card user-select-all">4242 4242 4242 4242</code>
                            <span class="small">{{ __('checkout.demo_expiry_cvc') }}</span>
                        </div>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('actions.close') }}"></button>
                </div>
            @endif
            <div class="card-body p-4">
                <form wire:submit.prevent="processPayment">
                    <!-- Dirección de Envío -->
                    <h5 class="mb-4 text-primary fw-bold">{{ __('checkout.shipping_address') }}</h5>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="street" class="form-label">{{ __('checkout.street') }}</label>
                            <input type="text" id="street" wire:model.live="street" class="form-control" placeholder="{{ __('checkout.street_placeholder') }}" />
                            @error('street') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="postalCode" class="form-label">{{ __('checkout.postal_code') }}</label>
                            <input type="text" id="postalCode" wire:model.live.debounce.500ms="postalCode" class="form-control" placeholder="{{ __('checkout.postal_code_placeholder') }}" />
                            @error('postalCode') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="city" class="form-label">{{ __('checkout.city') }}</label>
                            @if($apiAvailable)
                                <select id="city" wire:model.live="city" class="form-select" @disabled(empty($cityOptions))>
                                    <option value="" disabled hidden>{{ __('checkout.city_select_placeholder') }}</option>
                                    @foreach ($cityOptions as $cityOption)
                                        <option value="{{ $cityOption }}">{{ $cityOption }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" id="city" wire:model.live="city" class="form-control" />
                            @endif
                            @error('city') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="province" class="form-label">{{ __('checkout.province') }}</label>
                            <input type="text" id="province" wire:model.live="province" class="form-control" @readonly($apiAvailable ?? false) />
                            @error('province') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                   <!-- Mensaje / Indicador de estado de dirección -->
                    <div class="mb-3">
                        @if(empty(array_filter($originalAddress)))
                            <p class="text-info small mb-0">{{ __('checkout.save_as_default_info') }}</p>
                        @elseif($this->hasChanges)
                            <p class="text-warning small mb-0">{{ __('checkout.address_changed_info') }}</p>
                        @else
                            <p class="text-muted small mb-0">{{ __('checkout.address_saved_info') }}</p>
                        @endif
                    </div>

                    <!-- Botón de Finalizar Compra -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            {{ __('checkout.confirm_purchase') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </x-card-public>
</div>
