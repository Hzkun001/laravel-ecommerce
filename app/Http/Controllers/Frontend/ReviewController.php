<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::where('id', $request->order_id)
                      ->where('user_id', auth()->id())
                      ->where('status', 'completed')
                      ->firstOrFail();

        // Check if user actually bought this product in this order
        $hasProduct = $order->items()->where('product_id', $request->product_id)->exists();
        if (!$hasProduct) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan dalam pesanan ini.');
        }

        // Check if already reviewed
        $exists = Review::where('user_id', auth()->id())
                        ->where('order_id', $order->id)
                        ->where('product_id', $request->product_id)
                        ->exists();
        
        if ($exists) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
            'order_id' => $order->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }
}
