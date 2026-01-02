<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Ваш кошик порожній');
        }

        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return view('checkout.index', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'customer_email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'apartment' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postcode' => 'required|string|max:20',
            'customer_phone' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'delivery_method' => 'required|in:ship,pickup',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Ваш кошик порожній');
        }

        try {
            DB::beginTransaction();

            // Створити повну адресу
            $fullAddress = trim(implode(', ', array_filter([
                $validated['address'],
                $validated['apartment'],
                $validated['city'],
                $validated['state'],
                $validated['postcode'],
                $validated['country']
            ])));

            // Створити повне ім'я
            $fullName = trim($validated['first_name'] . ' ' . $validated['last_name']);
            if (!empty($validated['company'])) {
                $fullName .= ' (' . $validated['company'] . ')';
            }

            // Підрахувати загальну суму
            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += floatval($item['price']) * intval($item['quantity']);
            }

            // Створити замовлення
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $fullName,
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $fullAddress,
                'payment_method' => 'cash', // Дефолтне значення
                'payment_status' => 'pending',
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'notes' => null,
            ]);

            // Створити товари замовлення
            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'product_name' => strip_tags(html_entity_decode($item['name'])),
                    'quantity' => intval($item['quantity']),
                    'price' => floatval($item['price']),
                    'subtotal' => floatval($item['price']) * intval($item['quantity']),
                ]);
            }

            // Очистити кошик
            session()->forget('cart');

            DB::commit();

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Замовлення успішно оформлено!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput()
                ->with('error', 'Помилка при оформленні замовлення: ' . $e->getMessage());
        }
    }

    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);

        // Перевірити що це замовлення поточного користувача
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }
}
