@extends('layouts.app')

@section('title', 'Головна - E-Shop Кухлі')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Ласкаво просимо в наш магазин кухлів!</h1>
                    <p class="lead mb-4">
                        Великий вибір якісних кухлів за чудовими цінами.
                        Швидка доставка та відмінний сервіс.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-cup-hot"></i> Переглянути каталог
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="bi bi-cup-hot-fill" style="font-size: 10rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Категорії товарів</h2>
            <div class="row g-4">
                @forelse($categories as $category)
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                            <div class="card category-card border-0 shadow-sm h-100">
                                <div class="card-body text-center p-4">
                                    <div class="mb-3">
                                        <i class="bi bi-cup-hot text-primary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title mb-2">{{ $category->name }}</h5>
                                    <p class="text-muted small mb-0">
                                        {{ $category->products_count }} товарів
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> Категорії ще не додано
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Collections Preview -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Популярні колекції</h2>
            <div class="row g-4">
                @foreach(['christmas' => 'Різдво', 'mothers_day' => 'День матері', 'flowers' => 'Квіти', 'animals' => 'Тварини'] as $key => $name)
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('products.index', ['collection' => $key]) }}" class="text-decoration-none">
                            <div class="card category-card border-0 shadow-sm h-100">
                                <div class="card-body text-center p-4">
                                    <div class="mb-3">
                                        @if($key == 'christmas')
                                            <i class="bi bi-snow2 text-danger" style="font-size: 3rem;"></i>
                                        @elseif($key == 'mothers_day')
                                            <i class="bi bi-heart-fill text-danger" style="font-size: 3rem;"></i>
                                        @elseif($key == 'flowers')
                                            <i class="bi bi-flower2 text-success" style="font-size: 3rem;"></i>
                                        @else
                                            <i class="bi bi-emoji-smile text-warning" style="font-size: 3rem;"></i>
                                        @endif
                                    </div>
                                    <h5 class="card-title mb-0">{{ $name }}</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Рекомендовані товари</h2>
            <div class="row g-4">
                @forelse($featuredProducts as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card product-card border-0 shadow-sm">
                            <div class="position-relative">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x250?text=Кухоль' }}"
                                     class="card-img-top product-image"
                                     alt="{{ $product->name }}">

                                @if($product->is_featured)
                                    <span class="badge bg-success position-absolute top-0 start-0 m-2">
                                        <i class="bi bi-star-fill"></i> ХІТ
                                    </span>
                                @endif

                                @if($product->availability == 'pre_order')
                                    <span class="badge bg-info position-absolute top-0 end-0 m-2">
                                        Під замовлення
                                    </span>
                                @elseif($product->stock < 10 && $product->stock > 0)
                                    <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                        Залишилось {{ $product->stock }}
                                    </span>
                                @elseif($product->stock == 0)
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                        Немає в наявності
                                    </span>
                                @endif
                            </div>

                            <div class="card-body">
                                @if($product->collection)
                                    <span class="badge bg-light text-dark border mb-2">
                                        {{ $product->collection_name }}
                                    </span>
                                @endif

                                <h5 class="card-title mb-2">
                                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                        {{ $product->name }}
                                    </a>
                                </h5>
                                <p class="card-text text-muted small" style="min-height: 60px;">
                                    {{ Str::limit($product->description, 80) }}
                                </p>

                                @if($product->sales_count > 0)
                                    <div class="text-muted small mb-2">
                                        <i class="bi bi-fire text-danger"></i> Продано: {{ $product->sales_count }}
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 mb-0 text-primary">
                                        ${{ number_format($product->price, 2) }}
                                    </span>

                                    @if($product->stock > 0 || $product->availability == 'pre_order')
                                        <form action="{{ route('cart.add', $product) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus"></i> В кошик
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            Недоступно
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> Товарів ще немає
                        </div>
                    </div>
                @endforelse
            </div>

            @if($featuredProducts->count() > 0)
                <div class="text-center mt-5">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
                        Переглянути всі товари <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="bi bi-truck text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4>Швидка доставка</h4>
                        <p class="text-muted">Доставимо ваше замовлення якнайшвидше</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4>Гарантія якості</h4>
                        <p class="text-muted">Всі товари пройшли перевірку якості</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="bi bi-headset text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4>Підтримка 24/7</h4>
                        <p class="text-muted">Наша команда завжди готова допомогти</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
