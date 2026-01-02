<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyOrdersController extends Controller
{
    /**
     * Показати список замовлень користувача
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orWhere('customer_email', Auth::user()->email)
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('my-orders.index', compact('orders'));
    }

    /**
     * Показати деталі конкретного замовлення
     */
    public function show($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where(function ($query) {
                $query->where('user_id', Auth::id())
                    ->orWhere('customer_email', Auth::user()->email);
            })
            ->with('items.product')
            ->firstOrFail();

        return view('my-orders.show', compact('order'));
    }
}
