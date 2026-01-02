@extends('layouts.app')

@section('title', 'Мої замовлення')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">
            <i class="bi bi-box-seam"></i> Мої замовлення
        </h2>

        @forelse($orders as $order)
            <div class="card border-0 shadow-sm mb-4 hover-shadow" style="transition: all 0.3s;">
                <div class="card-body p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-2">
                                <i class="bi bi-receipt"></i> Замовлення #{{ $order->order_number }}
                            </h5>
                            <div class="text-muted small">
                                <i class="bi bi-calendar3"></i> {{ $order->created_at->format('d.m.Y о H:i') }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="mb-2">
                        <span class="badge {{ $order->status === 'pending' ? 'bg-warning' : ($order->status === 'processing' ? 'bg-primary' : ($order->status === 'shipped' ? 'bg-info' : ($order->status === 'delivered' ? 'bg-success' : 'bg-danger'))) }} fs-6">
                            @if($order->status === 'pending') В очікуванні
                            @elseif($order->status === 'processing') В обробці
                            @elseif($order->status === 'shipped') Відправлено
                            @elseif($order->status === 'delivered') Доставлено
                            @else Скасовано
                            @endif
                        </span>
                            </div>
                            <div class="text-primary fw-bold fs-5">
                                ${{ number_format($order->total_amount, 2) }}
                            </div>
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="mb-3">
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($order->items->take(4) as $item)
                                <div class="d-flex align-items-center bg-light rounded p-2" style="min-width: 200px;">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                             class="rounded me-2"
                                             style="width: 40px; height: 40px; object-fit: cover;"
                                             alt="">
                                    @else
                                        <div class="bg-secondary rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-image text-white"></i>
                                        </div>
                                    @endif
                                    <div class="small flex-grow-1">
                                        <div class="text-truncate" style="max-width: 120px;">{{ $item->product_name }}</div>
                                        <div class="text-muted">×{{ $item->quantity }}</div>
                                    </div>
                                </div>
                            @endforeach
                            @if($order->items->count() > 4)
                                <div class="d-flex align-items-center justify-content-center bg-light rounded p-2" style="min-width: 80px;">
                                    <span class="text-muted">+{{ $order->items->count() - 4 }} ще</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <div class="small text-muted">
                            <i class="bi bi-box"></i> Товарів: {{ $order->items->count() }} |
                            <i class="bi bi-credit-card"></i>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning' }}">
                        @if($order->payment_status === 'paid') Оплачено
                                @else Очікує оплати
                                @endif
                    </span>
                        </div>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-eye"></i> Деталі замовлення
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="row justify-content-center">
                <div class="col-md-6 text-center">
                    <div class="card border-0 shadow-sm py-5">
                        <div class="card-body">
                            <i class="bi bi-box-seam text-muted" style="font-size: 5rem;"></i>
                            <h4 class="mt-4 mb-3">У вас ще немає замовлень</h4>
                            <p class="text-muted mb-4">Почніть робити покупки!</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="bi bi-shop"></i> До каталогу
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse

        @if($orders->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <style>
        .hover-shadow:hover {
            box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.15) !important;
        }
    </style>
@endsection
