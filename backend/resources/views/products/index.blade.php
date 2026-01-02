@extends('layouts.app')

@section('title', 'Каталог кухлів')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar with Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="bi bi-funnel"></i> Фільтри
                        </h5>

                        <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                            <!-- Collection Filter -->
                            <div class="mb-4">
                                <h6 class="mb-3">Колекція</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="collection" value="" id="all_collections"
                                           {{ !request('collection') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label" for="all_collections">
                                        Всі колекції
                                    </label>
                                </div>
                                @foreach(\App\Models\Product::$collections as $key => $name)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="collection" value="{{ $key }}"
                                               id="collection_{{ $key }}"
                                               {{ request('collection') == $key ? 'checked' : '' }}
                                               onchange="this.form.submit()">
                                        <label class="form-check-label" for="collection_{{ $key }}">
                                            {{ $name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Availability Filter -->
                            <div class="mb-4">
                                <h6 class="mb-3">Наявність</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="availability" value="" id="all_availability"
                                           {{ !request('availability') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label" for="all_availability">
                                        Всі товари
                                    </label>
                                </div>
                                @foreach(\App\Models\Product::$availabilityStatuses as $key => $name)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="availability" value="{{ $key }}"
                                               id="availability_{{ $key }}"
                                               {{ request('availability') == $key ? 'checked' : '' }}
                                               onchange="this.form.submit()">
                                        <label class="form-check-label" for="availability_{{ $key }}">
                                            {{ $name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Price Filter -->
                            <div class="mb-4">
                                <h6 class="mb-3">Ціна</h6>
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text">Від</span>
                                    <input type="number" name="price_from" class="form-control" placeholder="0" value="{{ request('price_from') }}">
                                </div>
                                <div class="input-group input-group-sm mb-3">
                                    <span class="input-group-text">До</span>
                                    <input type="number" name="price_to" class="form-control" placeholder="10000" value="{{ request('price_to') }}">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    Застосувати
                                </button>
                            </div>

                            <!-- Clear Filters -->
                            @if(request()->hasAny(['collection', 'availability', 'price_from', 'price_to', 'sort']))
                                <div class="mb-3">
                                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                                        <i class="bi bi-x-circle"></i> Скинути фільтри
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h2 class="mb-1">Каталог кухлів</h2>
                        <span class="text-muted">Знайдено: {{ $products->total() }} товарів</span>
                    </div>

                    <!-- Sort Dropdown -->
                    <div class="d-flex align-items-center gap-2">
                        <label for="sortSelect" class="text-nowrap mb-0">Сортувати:</label>
                        <select class="form-select form-select-sm" id="sortSelect" style="width: auto; min-width: 200px;"
                                onchange="updateSort(this.value)">
                            <option value="">За замовчуванням</option>
                            <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>
                                Рекомендовані
                            </option>
                            <option value="best_selling" {{ request('sort') == 'best_selling' ? 'selected' : '' }}>
                                Найпопулярніші
                            </option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                A-Z
                            </option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                Z-A
                            </option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Ціна: дешевші
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Ціна: дорожчі
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Active Filters Display -->
                @if(request()->hasAny(['collection', 'availability']))
                    <div class="mb-4">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="text-muted small">Активні фільтри:</span>
                            @if(request('collection'))
                                <span class="badge bg-primary">
                                    Колекція: {{ \App\Models\Product::$collections[request('collection')] }}
                                    <a href="{{ route('products.index', array_merge(request()->except('collection'), request()->only(['availability', 'price_from', 'price_to', 'sort']))) }}"
                                       class="text-white text-decoration-none ms-1">×</a>
                                </span>
                            @endif
                            @if(request('availability'))
                                <span class="badge bg-primary">
                                    {{ \App\Models\Product::$availabilityStatuses[request('availability')] }}
                                    <a href="{{ route('products.index', array_merge(request()->except('availability'), request()->only(['collection', 'price_from', 'price_to', 'sort']))) }}"
                                       class="text-white text-decoration-none ms-1">×</a>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-lg-4 col-md-6">
                            <div class="card product-card border-0 shadow-sm h-100">
                                <div class="position-relative">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x250?text=No+Image' }}"
                                         class="card-img-top product-image"
                                         alt="{{ $product->name }}">

                                    @if($product->is_featured)
                                        <span class="badge bg-success position-absolute top-0 start-0 m-2">
                                            <i class="bi bi-star-fill"></i> Рекомендуємо
                                        </span>
                                    @endif

                                    @if($product->availability == 'pre_order')
                                        <span class="badge bg-info position-absolute top-0 end-0 m-2">
                                            Під замовлення
                                        </span>
                                    @elseif($product->stock < 10 && $product->stock > 0)
                                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                            Залишилось {{ $product->stock }} шт
                                        </span>
                                    @elseif($product->stock == 0)
                                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                            Немає в наявності
                                        </span>
                                    @endif
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        @if($product->collection)
                                            <span class="badge bg-light text-dark border me-1">
                                                {{ $product->collection_name }}
                                            </span>
                                        @endif
                                        <span class="badge bg-light text-dark border">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>

                                    <h5 class="card-title mb-2">
                                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ Str::limit($product->description, 100) }}
                                    </p>

                                    @if($product->sales_count > 0)
                                        <div class="text-muted small mb-2">
                                            <i class="bi bi-fire"></i> Продано: {{ $product->sales_count }}
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <span class="h5 mb-0 text-primary">
                                            ${{ number_format($product->price, 2) }}
                                        </span>

                                        @if($product->stock > 0 || $product->availability == 'pre_order')
                                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-cart-plus"></i> До кошика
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
                                <i class="bi bi-info-circle"></i> Товарів не знайдено. Спробуйте змінити фільтри.
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function updateSort(value) {
            const url = new URL(window.location);
            if (value) {
                url.searchParams.set('sort', value);
            } else {
                url.searchParams.delete('sort');
            }
            window.location = url;
        }
    </script>
@endpush
