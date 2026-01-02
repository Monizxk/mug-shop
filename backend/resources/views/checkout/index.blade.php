@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="container-fluid" style="background: #fafafa; min-height: 100vh;">
        <div class="row justify-content-center py-4">
            <div class="col-xl-10">
                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-7">
                        <div class="bg-white p-4 rounded shadow-sm">
                            <form action="{{ route('checkout.process') }}" method="POST">
                                @csrf

                                <!-- Hidden payment method (default) -->
                                <input type="hidden" name="payment_method" value="cash">

                                <!-- Contact -->
                                <div class="mb-5">
                                    <h5 class="fw-bold mb-3">Contact</h5>
                                    <input type="email" class="form-control form-control-lg @error('customer_email') is-invalid @enderror"
                                           name="customer_email"
                                           value="{{ old('customer_email', Auth::user()->email ?? '') }}"
                                           placeholder="Email"
                                           required>
                                    @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                    <div class="form-check mt-3">
                                        <input class="form-check-input" type="checkbox" id="email_offers" name="email_offers">
                                        <label class="form-check-label" for="email_offers">
                                            Email me with news and offers
                                        </label>
                                    </div>
                                </div>

                                <!-- Delivery -->
                                <div class="mb-5">
                                    <h5 class="fw-bold mb-3">Delivery</h5>

                                    <!-- Delivery Methods -->
                                    <div class="mb-3">
                                        <div class="border rounded-3 overflow-hidden">
                                            <div class="form-check p-3 m-0 border-bottom bg-light">
                                                <input class="form-check-input" type="radio" name="delivery_method" id="method_ship" value="ship" checked>
                                                <label class="form-check-label w-100 d-flex justify-content-between align-items-center" for="method_ship">
                                                    <span>Ship</span>
                                                    <i class="bi bi-truck text-muted"></i>
                                                </label>
                                            </div>
                                            <div class="form-check p-3 m-0">
                                                <input class="form-check-input" type="radio" name="delivery_method" id="method_pickup" value="pickup">
                                                <label class="form-check-label w-100 d-flex justify-content-between align-items-center" for="method_pickup">
                                                    <span>Pick up</span>
                                                    <i class="bi bi-shop text-muted"></i>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Country/Region (TEXT INPUT) -->
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">Country/Region</label>
                                        <input type="text" class="form-control form-control-lg @error('country') is-invalid @enderror"
                                               name="country"
                                               value="{{ old('country', 'Ukraine') }}"
                                               placeholder="Country"
                                               required>
                                        @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <!-- First & Last Name -->
                                    <div class="row g-3 mb-3">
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

                                    <!-- Company -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control form-control-lg"
                                               name="company"
                                               value="{{ old('company') }}"
                                               placeholder="Company (optional)">
                                    </div>

                                    <!-- Address -->
                                    <div class="mb-3">
                                        <div class="position-relative">
                                            <input type="text" class="form-control form-control-lg pe-5 @error('address') is-invalid @enderror"
                                                   name="address"
                                                   value="{{ old('address') }}"
                                                   placeholder="Address"
                                                   required>
                                            <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <!-- Apartment -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control form-control-lg"
                                               name="apartment"
                                               value="{{ old('apartment') }}"
                                               placeholder="Apartment, suite, etc. (optional)">
                                    </div>

                                    <!-- City, State, Postcode -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-4">
                                            <input type="text" class="form-control form-control-lg @error('city') is-invalid @enderror"
                                                   name="city"
                                                   value="{{ old('city') }}"
                                                   placeholder="City"
                                                   required>
                                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-4">
                                            <input type="text" class="form-control form-control-lg @error('state') is-invalid @enderror"
                                                   name="state"
                                                   value="{{ old('state') }}"
                                                   placeholder="State/Region"
                                                   required>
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
                                            <input type="tel" class="form-control form-control-lg pe-5 @error('customer_phone') is-invalid @enderror"
                                                   name="customer_phone"
                                                   value="{{ old('customer_phone') }}"
                                                   placeholder="Phone"
                                                   required>
                                            <button type="button" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-decoration-none p-0 me-3"
                                                    data-bs-toggle="tooltip"
                                                    title="In case we need to contact you about your order">
                                                <i class="bi bi-question-circle text-muted"></i>
                                            </button>
                                            @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="text_offers" name="text_offers">
                                        <label class="form-check-label" for="text_offers">
                                            Text me with news and offers
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg py-3 rounded-3 fw-semibold">
                                        Complete order
                                    </button>
                                </div>

                                <!-- Security Notice -->
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-lock-fill"></i> Secure and encrypted
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right Column - Order Summary -->
                    <div class="col-lg-5">
                        <div class="bg-white p-4 rounded shadow-sm">
                            <h5 class="fw-bold mb-4">Order summary</h5>

                            <!-- Cart Items -->
                            <div class="mb-4">
                                @foreach($cart as $id => $item)
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="position-relative me-3">
                                            <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : 'https://via.placeholder.com/64' }}"
                                                 class="rounded border"
                                                 style="width: 64px; height: 64px; object-fit: cover;"
                                                 alt="">
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-secondary"
                                                  style="font-size: 0.65rem; padding: 0.35em 0.5em;">
                                        {{ $item['quantity'] }}
                                    </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-medium mb-1">{{ strip_tags($item['name']) }}</div>
                                        </div>
                                        <div class="text-end fw-semibold">
                                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Discount Code -->
                            <div class="mb-4">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Discount code or gift card">
                                    <button class="btn btn-outline-secondary" type="button">Apply</button>
                                </div>
                            </div>

                            <hr>

                            <!-- Totals -->
                            <div class="mb-2">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-medium">${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">Shipping</span>
                                    <span class="text-success fw-medium">Free</span>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Total</h5>
                                <div class="text-end">
                                    <small class="text-muted d-block mb-1">USD</small>
                                    <h4 class="mb-0 fw-bold">${{ number_format($total, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        body {
            background: #fafafa !important;
        }
        .form-control-lg, .form-select-lg {
            padding: 0.875rem 1rem;
            font-size: 1rem;
            border-radius: 0.375rem;
        }
        .form-check-input {
            width: 1.25em;
            height: 1.25em;
            margin-top: 0.125em;
        }
        .form-check-input:checked {
            background-color: #0066FF;
            border-color: #0066FF;
        }
        .btn-primary {
            background-color: #0066FF;
            border-color: #0066FF;
        }
        .btn-primary:hover {
            background-color: #0052CC;
            border-color: #0052CC;
        }
    </style>

    @push('scripts')
        <script>
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        </script>
    @endpush
@endsection
