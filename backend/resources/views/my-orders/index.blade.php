@extends('layouts.app')

@section('title', 'Оформлення замовлення')

@section('content')
    <div class="container-fluid py-4" style="background: #fafafa;">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="row g-4">
                    <!-- Left Column - Forms -->
                    <div class="col-lg-7">
                        <div class="bg-white p-4 rounded">
                            <form action="{{ route('checkout.process') }}" method="POST">
                                @csrf

                                <!-- Contact -->
                                <div class="mb-4">
                                    <h5 class="mb-3">Contact</h5>
                                    <div class="mb-3">
                                        <input type="email" class="form-control form-control-lg @error('customer_email') is-invalid @enderror"
                                               name="customer_email"
                                               value="{{ old('customer_email', Auth::user()->email ?? '') }}"
                                               placeholder="Email"
                                               required>
                                        @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_news" name="email_news">
                                        <label class="form-check-label" for="email_news">
                                            Email me with news and offers
                                        </label>
                                    </div>
                                </div>

                                <!-- Delivery -->
                                <div class="mb-4">
                                    <h5 class="mb-3">Delivery</h5>

                                    <!-- Delivery Method -->
                                    <div class="mb-3">
                                        <div class="form-check border rounded p-3 mb-2">
                                            <input class="form-check-input" type="radio" name="delivery_method" id="delivery_ship" value="ship" checked>
                                            <label class="form-check-label d-flex justify-content-between w-100" for="delivery_ship">
                                                <span><i class="bi bi-truck"></i> Ship</span>
                                            </label>
                                        </div>
                                        <div class="form-check border rounded p-3">
                                            <input class="form-check-input" type="radio" name="delivery_method" id="delivery_pickup" value="pickup">
                                            <label class="form-check-label d-flex justify-content-between w-100" for="delivery_pickup">
                                                <span><i class="bi bi-shop"></i> Pick up (Australia Only)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Country/Region -->
                                    <div class="mb-3">
                                        <label class="form-label">Country/Region</label>
                                        <select class="form-select form-select-lg" name="country" required>
                                            <option value="Ukraine" selected>Ukraine</option>
                                            <option value="USA">United States</option>
                                            <option value="UK">United Kingdom</option>
                                            <option value="Poland">Poland</option>
                                        </select>
                                    </div>

                                    <!-- First & Last Name -->
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="text" class="form-control form-control-lg @error('first_name') is-invalid @enderror"
                                                   name="first_name"
                                                   value="{{ old('first_name') }}"
                                                   placeholder="First name"
                                                   required>
                                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-6">
                                            <input type="text" class="form-control form-control-lg @error('last_name') is-invalid @enderror"
                                                   name="last_name"
                                                   value="{{ old('last_name') }}"
                                                   placeholder="Last name"
                                                   required>
                                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <!-- Company (optional) -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control form-control-lg"
                                               name="company"
                                               value="{{ old('company') }}"
                                               placeholder="Company (optional)">
                                    </div>

                                    <!-- Address -->
                                    <div class="mb-3">
                                        <div class="position-relative">
                                            <input type="text" class="form-control form-control-lg @error('address') is-invalid @enderror"
                                                   name="address"
                                                   value="{{ old('address') }}"
                                                   placeholder="Address"
                                                   required>
                                            <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <!-- Apartment (optional) -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control form-control-lg"
                                               name="apartment"
                                               value="{{ old('apartment') }}"
                                               placeholder="Apartment, suite, etc. (optional)">
                                    </div>

                                    <!-- City, State, Postcode -->
                                    <div class="row mb-3">
                                        <div class="col-4">
                                            <input type="text" class="form-control form-control-lg @error('city') is-invalid @enderror"
                                                   name="city"
                                                   value="{{ old('city') }}"
                                                   placeholder="City"
                                                   required>
                                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select form-select-lg @error('state') is-invalid @enderror" name="state" required>
                                                <option value="">State/territory</option>
                                                <option value="Kyiv">Київська</option>
                                                <option value="Lviv">Львівська</option>
                                                <option value="Odesa">Одеська</option>
                                                <option value="Kharkiv">Харківська</option>
                                            </select>
                                            @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-4">
                                            <input type="text" class="form-control form-control-lg @error('postcode') is-invalid @enderror"
                                                   name="postcode"
                                                   value="{{ old('postcode') }}"
                                                   placeholder="Postcode"
                                                   required>
                                            @error('postcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="mb-3">
                                        <div class="position-relative">
                                            <input type="tel" class="form-control form-control-lg @error('customer_phone') is-invalid @enderror"
                                                   name="customer_phone"
                                                   value="{{ old('customer_phone') }}"
                                                   placeholder="Phone"
                                                   required>
                                            <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-decoration-none text-muted" style="font-size: 0.9rem;">
                                                <i class="bi bi-question-circle"></i>
                                            </button>
                                            @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="text_news" name="text_news">
                                        <label class="form-check-label" for="text_news">
                                            Text me with news and offers
                                        </label>
                                    </div>
                                </div>

                                <!-- Shipping Method -->
                                <div class="mb-4 d-none" id="shipping_method_section">
                                    <h5 class="mb-3">Shipping method</h5>
                                    <div class="border rounded p-3 bg-light text-muted">
                                        Enter your shipping address to view available shipping methods
                                    </div>
                                </div>

                                <!-- Payment -->
                                <div class="mb-4">
                                    <h5 class="mb-3">Payment</h5>
                                    <p class="text-muted small mb-3">All transactions are secure and encrypted.</p>

                                    <!-- Payment Method Selection -->
                                    <div class="border rounded overflow-hidden mb-3">
                                        <div class="form-check p-3 bg-light border-bottom m-0">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_card" value="card" checked>
                                            <label class="form-check-label d-flex justify-content-between w-100" for="payment_card">
                                                <span>Credit card</span>
                                                <span>
                                                <img src="https://cdn.shopify.com/shopifycloud/checkout-web/assets/0169695890db3db16bfe.svg" height="20" alt="Visa">
                                                <img src="https://cdn.shopify.com/shopifycloud/checkout-web/assets/ae9ceec48b1dc489596c.svg" height="20" alt="Mastercard">
                                            </span>
                                            </label>
                                        </div>

                                        <!-- Card Details -->
                                        <div class="p-3" id="card_details">
                                            <div class="mb-3">
                                                <div class="position-relative">
                                                    <input type="text" class="form-control form-control-lg"
                                                           name="card_number"
                                                           placeholder="Card number"
                                                           maxlength="19">
                                                    <i class="bi bi-lock-fill position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <input type="text" class="form-control form-control-lg"
                                                           name="expiration"
                                                           placeholder="Expiration date (MM / YY)"
                                                           maxlength="7">
                                                </div>
                                                <div class="col-6">
                                                    <div class="position-relative">
                                                        <input type="text" class="form-control form-control-lg"
                                                               name="security_code"
                                                               placeholder="Security code"
                                                               maxlength="4">
                                                        <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-decoration-none text-muted">
                                                            <i class="bi bi-question-circle"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <input type="text" class="form-control form-control-lg"
                                                       name="name_on_card"
                                                       placeholder="Name on card">
                                            </div>

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="billing_same" name="billing_same" checked>
                                                <label class="form-check-label" for="billing_same">
                                                    Use shipping address as billing address
                                                </label>
                                            </div>
                                        </div>

                                        <div class="form-check p-3 border-top m-0">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_cash" value="cash">
                                            <label class="form-check-label d-flex align-items-center" for="payment_cash">
                                                <span>Cash on delivery</span>
                                            </label>
                                        </div>

                                        <div class="form-check p-3 border-top m-0">
                                            <input class="form-check-input" type="radio" name="payment_method" id="payment_paypal" value="paypal">
                                            <label class="form-check-label d-flex justify-content-between w-100" for="payment_paypal">
                                                <span>PayPal</span>
                                                <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_37x23.jpg" height="20" alt="PayPal">
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Remember me -->
                                <div class="mb-4">
                                    <h5 class="mb-3">Remember me</h5>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="save_info" name="save_info">
                                        <label class="form-check-label" for="save_info">
                                            Save my information for a faster checkout
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg py-3">
                                        Pay now
                                    </button>
                                </div>
                            </form>

                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="bi bi-lock-fill"></i> Secure and encrypted
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Summary -->
                    <div class="col-lg-5">
                        <div class="bg-white p-4 rounded">
                            <!-- Items -->
                            <div class="mb-4">
                                @foreach($cart as $id => $item)
                                    <div class="d-flex mb-3">
                                        <div class="position-relative me-3">
                                            <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : 'https://via.placeholder.com/64' }}"
                                                 class="rounded border"
                                                 style="width: 64px; height: 64px; object-fit: cover;"
                                                 alt="">
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-secondary" style="font-size: 0.7rem;">
                                        {{ $item['quantity'] }}
                                    </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-medium">{{ strip_tags($item['name']) }}</div>
                                        </div>
                                        <div class="text-end">
                                            <strong>${{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Discount Code -->
                            <div class="mb-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Discount code or gift card">
                                    <button class="btn btn-outline-secondary" type="button">Apply</button>
                                </div>
                            </div>

                            <!-- Totals -->
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                                    <span>Shipping</span>
                                    <span class="text-muted">Calculated at next step</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Total</h5>
                                    <div class="text-end">
                                        <small class="text-muted d-block">USD</small>
                                        <h4 class="mb-0">${{ number_format($total, 2) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-control-lg, .form-select-lg {
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }
        .form-check-input {
            width: 1.25em;
            height: 1.25em;
        }
    </style>

    @push('scripts')
        <script>
            // Toggle payment details
            document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    document.getElementById('card_details').style.display =
                        this.value === 'card' ? 'block' : 'none';
                });
            });

            // Format card number
            document.querySelector('input[name="card_number"]')?.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, '');
                let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
                e.target.value = formatted;
            });

            // Format expiration
            document.querySelector('input[name="expiration"]')?.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    e.target.value = value.slice(0,2) + ' / ' + value.slice(2,4);
                } else {
                    e.target.value = value;
                }
            });
        </script>
    @endpush
@endsection
