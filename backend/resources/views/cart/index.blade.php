@extends('layouts.app')

@section('title', 'Кошик')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">
            <i class="bi bi-cart3"></i> Кошик покупок
        </h2>

        @if(empty($cart) || count($cart) === 0)
            <div class="row justify-content-center">
                <div class="col-md-6 text-center">
                    <div class="card border-0 shadow-sm py-5">
                        <div class="card-body">
                            <i class="bi bi-cart-x text-muted" style="font-size: 5rem;"></i>
                            <h4 class="mt-4 mb-3">Ваш кошик порожній</h4>
                            <p class="text-muted mb-4">
                                Додайте товари з каталогу, щоб побачити їх тут
                            </p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="bi bi-shop"></i> Перейти до каталогу
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            @foreach($cart as $id => $item)
                                <div class="row align-items-center border-bottom pb-3 mb-3">
                                    <div class="col-md-2 col-3">
                                        <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : 'https://via.placeholder.com/100?text=No+Image' }}"
                                             class="img-fluid rounded"
                                             alt="{{ $item['name'] }}">
                                    </div>
                                    <div class="col-md-4 col-9">
                                        <h5 class="mb-1">{{ $item['name'] }}</h5>
                                        <p class="text-muted small mb-0">
                                            ${{ number_format($item['price'], 2) }} за шт
                                        </p>
                                    </div>
                                    <div class="col-md-3 col-6 mt-2 mt-md-0">
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group input-group-sm">
                                                <button type="button" class="btn btn-outline-secondary"
                                                        onclick="decrementQuantity(this)">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <input type="number" name="quantity"
                                                       class="form-control text-center"
                                                       value="{{ $item['quantity'] }}"
                                                       min="1"
                                                       max="99"
                                                       onchange="this.form.submit()">
                                                <button type="button" class="btn btn-outline-secondary"
                                                        onclick="incrementQuantity(this)">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-2 col-4 text-end mt-2 mt-md-0">
                                        <strong class="text-primary">
                                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </strong>
                                    </div>
                                    <div class="col-md-1 col-2 text-end mt-2 mt-md-0">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Видалити товар з кошика?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach

                            <div class="text-end mt-3">
                                <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-outline-danger"
                                            onclick="return confirm('Очистити весь кошик?')">
                                        <i class="bi bi-trash"></i> Очистити кошик
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Підсумок замовлення</h5>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Товарів:</span>
                                <span>{{ count($cart) }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Сума:</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Доставка:</span>
                                <span class="text-success">Безкоштовно</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-4">
                                <strong>Разом:</strong>
                                <strong class="text-primary h5 mb-0">
                                    ${{ number_format($total, 2) }}
                                </strong>
                            </div>

                            @auth
                                <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mb-2">
                                    <i class="bi bi-credit-card"></i> Оформити замовлення
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">
                                    <i class="bi bi-box-arrow-in-right"></i> Увійти для оформлення
                                </a>
                                <div class="text-center text-muted small">
                                    або
                                    <a href="{{ route('register') }}">зареєструватися</a>
                                </div>
                            @endauth

                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-arrow-left"></i> Продовжити покупки
                            </a>

                            <div class="mt-4 pt-3 border-top">
                                <div class="text-center text-muted small">
                                    <i class="bi bi-shield-check"></i> Захищена оплата<br>
                                    <i class="bi bi-truck"></i> Швидка доставка
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        function decrementQuantity(button) {
            const input = button.nextElementSibling;
            if (input.value > 1) {
                input.stepDown();
                input.form.submit();
            }
        }

        function incrementQuantity(button) {
            const input = button.previousElementSibling;
            if (input.value < 99) {
                input.stepUp();
                input.form.submit();
            }
        }

        // Prevent negative quantities
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('change', function () {
                if (this.value < 1) this.value = 1;
                if (this.value > 99) this.value = 99;
            });
        });
    </script>
@endpush
