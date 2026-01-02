@extends('layouts.app')

@section('title', 'Замовлення оформлено')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Success Message -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                        </div>
                        <h2 class="mb-3">Дякуємо за замовлення!</h2>
                        <p class="lead mb-4">
                            Ваше замовлення <strong>№{{ $order->order_number }}</strong> успішно оформлено
                        </p>
                        <p class="text-muted">
                            Ми надіслали підтвердження на email: <strong>{{ $order->customer_email }}</strong>
                        </p>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Деталі замовлення</h5>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Номер замовлення:</div>
                            <div class="col-sm-8"><strong>{{ $order->order_number }}</strong></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Дата:</div>
                            <div class="col-sm-8">{{ $order->created_at->format('d.m.Y H:i') }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Статус:</div>
                            <div class="col-sm-8">
                                <span class="badge bg-warning">{{ $order->status_name }}</span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Спосіб оплати:</div>
                            <div class="col-sm-8">{{ $order->payment_method_name }}</div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4 text-muted">Загальна сума:</div>
                            <div class="col-sm-8"><strong class="text-primary">${{ number_format($order->total_amount, 2) }}</strong></div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Товари</h5>

                        @foreach($order->items as $item)
                            <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                @if($item->product && $item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                         class="rounded me-3"
                                         style="width: 60px; height: 60px; object-fit: cover;"
                                         alt="{{ $item->product_name }}">
                                @else
                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item->product_name }}</h6>
                                    <small class="text-muted">
                                        {{ $item->quantity }} × ${{ number_format($item->price, 2) }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <strong>${{ number_format($item->subtotal, 2) }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Адреса доставки</h5>
                        <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                        <p class="mb-1">{{ $order->customer_phone }}</p>
                        <p class="mb-0 text-muted">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="text-center">
                    <a href="{{ route('orders.index') }}" class="btn btn-primary me-2">
                        <i class="bi bi-list-ul"></i> Мої замовлення
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Продовжити покупки
                    </a>
                </div>

                <!-- Help Notice -->
                <div class="alert alert-info mt-4 text-center">
                    <i class="bi bi-info-circle"></i>
                    <strong>Потрібна допомога?</strong><br>
                    Зв'яжіться з нами: <a href="tel:+380441234567">+380 (44) 123-45-67</a>
                    або <a href="mailto:info@eshop.ua">info@eshop.ua</a>
                </div>
            </div>
        </div>
    </div>
@endsection
