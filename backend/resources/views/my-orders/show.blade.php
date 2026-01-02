@extends('layouts.app')

@section('title', 'Замовлення ' . $order->order_number)

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Шапка -->
        <div class="mb-8">
            <a href="{{ route('my-orders.index') }}" class="inline-flex items-center text-[#C19A6B] hover:text-[#A67C52] mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Назад до замовлень
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Замовлення {{ $order->order_number }}</h1>
            <p class="text-gray-600 mt-2">Створено {{ $order->created_at->format('d.m.Y о H:i') }}</p>
        </div>

        <!-- Відстеження статусу -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold mb-6">Статус замовлення</h2>

            @php
                $statuses = [
                    'pending' => ['name' => 'В очікуванні', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'processing' => ['name' => 'В обробці', 'icon' => 'M5 13l4 4L19 7'],
                    'shipped' => ['name' => 'Відправлено', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
                    'delivered' => ['name' => 'Доставлено', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];

                $currentStatusIndex = array_search($order->status, array_keys($statuses));
                if ($order->status === 'cancelled') {
                    $currentStatusIndex = -1;
                }
            @endphp

            @if($order->status === 'cancelled')
                <!-- Скасовано -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center gap-3">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-red-900">Замовлення скасовано</h3>
                        <p class="text-sm text-red-700">Якщо у вас є питання, зв'яжіться з нами</p>
                    </div>
                </div>
            @else
                <!-- Прогрес бар -->
                <div class="relative">
                    <!-- Лінія -->
                    <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 hidden md:block"></div>
                    <div class="absolute top-5 left-0 h-1 bg-[#C19A6B] hidden md:block transition-all duration-500"
                         style="width: {{ ($currentStatusIndex / (count($statuses) - 1)) * 100 }}%"></div>

                    <!-- Статуси -->
                    <div class="relative flex flex-col md:flex-row justify-between gap-4 md:gap-0">
                        @foreach($statuses as $key => $status)
                            @php
                                $statusIndex = array_search($key, array_keys($statuses));
                                $isCompleted = $statusIndex <= $currentStatusIndex;
                                $isCurrent = $key === $order->status;
                            @endphp
                            <div class="flex items-center md:flex-col md:items-center gap-3 md:gap-2">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center {{ $isCompleted ? 'bg-[#C19A6B] text-white' : 'bg-gray-200 text-gray-400' }} relative z-10 transition-all duration-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $status['icon'] }}"></path>
                                    </svg>
                                </div>
                                <div class="text-left md:text-center">
                                    <p class="font-medium {{ $isCompleted ? 'text-gray-900' : 'text-gray-500' }}">
                                        {{ $status['name'] }}
                                    </p>
                                    @if($isCurrent)
                                        <p class="text-sm text-[#C19A6B] font-semibold">Поточний статус</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Додаткова інфо про статус -->
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    @if($order->status === 'pending')
                        <p class="text-blue-900">✨ Ваше замовлення прийнято! Ми скоро почнемо його обробку.</p>
                    @elseif($order->status === 'processing')
                        <p class="text-blue-900">📦 Ваше замовлення в обробці. Готуємо товари до відправки.</p>
                    @elseif($order->status === 'shipped')
                        <p class="text-blue-900">🚚 Ваше замовлення відправлено! Очікуйте доставку найближчим часом.</p>
                    @elseif($order->status === 'delivered')
                        <p class="text-green-900">🎉 Ваше замовлення доставлено! Дякуємо за покупку!</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Товари -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Товари в замовленні</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex gap-4 pb-4 border-b border-gray-200 last:border-0 last:pb-0">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                     alt="{{ $item->product_name }}"
                                     class="w-20 h-20 object-cover rounded">
                            @else
                                <div class="w-20 h-20 bg-gray-200 rounded flex items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900">{{ $item->product_name }}</h3>
                                <p class="text-sm text-gray-600">Кількість: {{ $item->quantity }}</p>
                                <p class="text-sm text-gray-600">Ціна: ${{ number_format($item->price, 2) }}</p>
                                <p class="font-semibold text-[#C19A6B] mt-1">
                                    ${{ number_format($item->subtotal, 2) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Підсумок -->
                <div class="mt-6 pt-4 border-t border-gray-200">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Загальна сума:</span>
                        <span class="text-[#C19A6B]">${{ number_format($order->total_amount, 2) }}</span>
                    </div>

                    <!-- Статус оплати -->
                    <div class="mt-3 flex justify-between items-center">
                        <span class="text-sm text-gray-600">Статус оплати:</span>
                        @php
                            $paymentColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                                'refunded' => 'bg-gray-100 text-gray-800',
                            ];
                            $paymentNames = [
                                'pending' => 'Очікує оплати',
                                'paid' => 'Оплачено',
                                'failed' => 'Помилка оплати',
                                'refunded' => 'Повернуто',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $paymentNames[$order->payment_status] ?? $order->payment_status }}
                    </span>
                    </div>
                </div>
            </div>

            <!-- Інформація про доставку -->
            <div class="space-y-6">
                <!-- Контактна інформація -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4">Контактна інформація</h2>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-600">Отримувач</p>
                                <p class="font-medium">{{ $order->customer_name }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="font-medium">{{ $order->customer_email }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-600">Телефон</p>
                                <p class="font-medium">{{ $order->customer_phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Адреса доставки -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4">Адреса доставки</h2>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <p class="text-gray-700">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <!-- Спосіб оплати -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4">Спосіб оплати</h2>
                    @php
                        $paymentMethodNames = [
                            'cash' => 'Готівка при отриманні',
                            'card' => 'Оплата карткою',
                            'online' => 'Онлайн оплата',
                        ];
                    @endphp
                    <p class="text-gray-700">
                        {{ $paymentMethodNames[$order->payment_method] ?? $order->payment_method }}
                    </p>
                </div>

                <!-- Примітки -->
                @if($order->notes)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold mb-4">Примітки</h2>
                        <p class="text-gray-700">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Кнопки дій -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 bg-[#C19A6B] text-white px-6 py-3 rounded-lg hover:bg-[#A67C52] transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Продовжити покупки
            </a>
            <a href="mailto:support@example.com?subject=Питання про замовлення {{ $order->order_number }}"
               class="inline-flex items-center justify-center gap-2 border-2 border-[#C19A6B] text-[#C19A6B] px-6 py-3 rounded-lg hover:bg-[#C19A6B] hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Задати питання
            </a>
        </div>
    </div>
@endsection
