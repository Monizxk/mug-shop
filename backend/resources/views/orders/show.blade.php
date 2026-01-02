@extends('layouts.app')

@section('title', 'Замовлення #' . $order->order_number)

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-box-seam"></i> Замовлення #{{ $order->order_number }}
            </h2>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Назад
            </a>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <!-- Status -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Статус замовлення</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Статус замовлення:</strong><br>
                                <span class="badge {{ $order->status === 'pending' ? 'bg-warning' : ($order->status === 'processing' ? 'bg-primary' : ($order->status === 'shipped' ? 'bg-info' : ($order->status === 'delivered' ? 'bg-success' : 'bg-danger'))) }} fs-6 mt-2">
                                @if($order->status === 'pending') В очікуванні
                                    @elseif($order->status === 'processing') В обробці
                                    @elseif($order->status === 'shipped') Відправлено
                                    @elseif($order->status === 'delivered') Доставлено
                                    @else Скасовано
                                    @endif
                            </span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Статус оплати:</strong><br>
                                <span class="badge {{ $order->payment_status === 'pending' ? 'bg-warning' : ($order->payment_status === 'paid' ? 'bg-success' : 'bg-danger') }} fs-6 mt-2">
                                @if($order->payment_status === 'pending') Очікує оплати
                                    @elseif($order->payment_status === 'paid') Оплачено
                                    @else Помилка оплати
                                    @endif
                            </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Items -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Товари</h5>

                        @foreach($order->items as $item)
                            <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                @if($item->product && $item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                         class="rounded me-3"
                                         style="width: 80px; height: 80px; object-fit: cover;"
                                         alt="">
                                @else
                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="bi bi-image text-muted fs-3"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item->product_name }}</h6>
                                    <p class="text-muted small mb-1">Ціна: ${{ number_format($item->price, 2) }}</p>
                                    <p class="text-muted small mb-0">Кількість: {{ $item->quantity }} шт</p>
                                </div>
                                <div class="text-end">
                                    <strong class="text-primary">${{ number_format($item->subtotal, 2) }}</strong>
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <div class="text-end">
                                <h5 class="mb-0">
                                    Разом: <span class="text-primary">${{ number_format($order->total_amount, 2) }}</span>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Order Info -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Інформація про замовлення</h5>
                        <div class="mb-3">
                            <strong>Дата замовлення:</strong><br>
                            {{ $order->created_at->format('d.m.Y H:i') }}
                        </div>
                        <div class="mb-3">
                            <strong>Спосіб оплати:</strong><br>
                            @if($order->payment_method === 'cash') Готівка при отриманні
                            @elseif($order->payment_method === 'card') Оплата карткою
                            @else Онлайн оплата
                            @endif
                        </div>
                        <div class="mb-0">
                            <strong>Товарів:</strong><br>
                            {{ $order->items->count() }} шт
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="bi bi-person"></i> Контактні дані
                        </h5>
                        <div class="mb-3">
                            <strong>Ім'я:</strong><br>
                            {{ $order->customer_name }}
                        </div>
                        <div class="mb-3">
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a>
                        </div>
                        <div class="mb-0">
                            <strong>Телефон:</strong><br>
                            <a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-geo-alt"></i> Адреса доставки
                        </h5>
                        <p class="mb-0">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <!-- Help -->
                <div class="alert alert-info mt-4">
                    <strong><i class="bi bi-info-circle"></i> Потрібна допомога?</strong><br>
                    Зв'яжіться з нами:<br>
                    <i class="bi bi-telephone"></i> +380 (44) 123-45-67<br>
                    <i class="bi bi-envelope"></i> info@shop.ua
                </div>
            </div>
        </div>
    </div>
@endsection
