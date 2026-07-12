<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda toko dengan daftar produk.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $products = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest()
            ->get();

        return view('frontend.home', compact('products'));
    }

    /**
     * Menampilkan halaman detail produk menggunakan Route Model Binding.
     */
    public function detail(Product $product)
    {
        $product->load(['category', 'reviews.user']);
        $product->loadAvg('reviews', 'rating');
        $product->loadCount('reviews');

        return view('frontend.detail', compact('product'));
    }
}
