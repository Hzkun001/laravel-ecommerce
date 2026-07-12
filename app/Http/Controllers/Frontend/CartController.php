<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }

    /**
     * Menambahkan produk ke session cart.
     */
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $qty = $request->input('quantity', 1);
        
        $cart = session()->get('cart', []);

        // Jika produk sudah ada di keranjang, tambah quantity-nya
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            // Jika belum ada, tambahkan produk baru
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $qty,
                'image' => $product->image,
                'category' => $product->category ? $product->category->name : 'Tanpa Kategori',
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Menghapus produk dari session cart.
     */
    public function remove($id)
    {
        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    /**
     * Mengubah kuantitas produk di session cart.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:1'
        ]);

        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Kuantitas produk berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang!');
    }

    /**
     * Memproses kode kupon.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);

        $code = strtoupper($request->coupon_code);
        $coupon = \App\Models\Coupon::where('code', $code)->where('is_active', true)->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'Kode kupon tidak valid atau sudah tidak aktif.');
        }

        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $details) {
            $total += $details['price'] * $details['quantity'];
        }

        if ($coupon->min_order_amount > 0 && $total < $coupon->min_order_amount) {
            return redirect()->back()->with('error', 'Minimal belanja untuk kupon ini adalah Rp ' . number_format($coupon->min_order_amount, 0, ',', '.'));
        }

        session()->put('coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'min_order_amount' => $coupon->min_order_amount,
        ]);

        return redirect()->back()->with('success', 'Kupon diskon berhasil digunakan!');
    }

    /**
     * Menghapus kupon dari session.
     */
    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Kupon diskon berhasil dihapus.');
    }
}
