<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        // Створюємо замовлення
        $total = array_reduce($cart, fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);

        $order = Order::create([
            'user_id' => $request->user() ? $request->user()->id : null,
            'total' => $total,
            'status' => 'pending',
        ]);

        // Створюємо товари замовлення
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Очищаємо кошик
        $request->session()->forget('cart');

        return response()->json([
            'message' => 'Order created successfully',
            'order_id' => $order->id
        ]);
    }
}
