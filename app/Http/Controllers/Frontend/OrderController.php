<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.product', 'reviews'])->where('user_id', auth()->id())->latest()->get();
        return view('frontend.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('frontend.order_detail', compact('order'));
    }

    public function pay(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'unpaid') {
            return redirect()->route('orders.show', $order->id)->with('error', 'Pesanan ini sudah dibayar atau tidak bisa dibayar.');
        }

        return view('frontend.sneatpay', compact('order'));
    }

    public function simulatePay(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Simulasikan pembayaran sukses
        $order->update(['status' => 'paid']);

        return redirect()->route('orders.show', $order->id)->with('success', 'Pembayaran berhasil dikonfirmasi oleh SneatPay!');
    }
}
