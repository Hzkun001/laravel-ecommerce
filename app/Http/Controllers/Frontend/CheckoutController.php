<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart');

        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        return view('frontend.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'whatsapp_number' => 'required|string',
            'shipping_address' => 'required|string',
        ]);

        $cart = session()->get('cart');

        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        try {
            $orderId = DB::transaction(function () use ($request, $cart) {
                $totalPrice = 0;
                foreach ($cart as $details) {
                    $totalPrice += $details['price'] * $details['quantity'];
                }

                $discountAmount = 0;
                $couponCode = null;
                if (session('coupon')) {
                    $coupon = session('coupon');
                    if ($totalPrice >= $coupon['min_order_amount']) {
                        $couponCode = $coupon['code'];
                        if ($coupon['type'] === 'percent') {
                            $discountAmount = $totalPrice * ($coupon['value'] / 100);
                        } else {
                            $discountAmount = $coupon['value'];
                        }
                    }
                }

                $grandTotal = max(0, $totalPrice - $discountAmount);

                $order = Order::create([
                    'user_id'          => auth()->id(),
                    'order_number'     => 'ORD-' . strtoupper(Str::random(10)),
                    'whatsapp_number'  => $request->whatsapp_number,
                    'shipping_address' => $request->shipping_address,
                    'total_price'      => $grandTotal,
                    'status'           => 'unpaid',
                    'coupon_code'      => $couponCode,
                    'discount_amount'  => $discountAmount,
                ]);

                foreach ($cart as $productId => $details) {
                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if ($product->stock < $details['quantity']) {
                        throw new \Exception('Stok produk "' . $product->name . '" tidak mencukupi.');
                    }

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $productId,
                        'quantity'   => $details['quantity'],
                        'price'      => $details['price'],
                    ]);

                    $product->decrement('stock', $details['quantity']);
                }

                session()->forget('cart');
                session()->forget('coupon');

                return $order->id;
            });

            return redirect()->route('orders.pay', $orderId)
                ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
