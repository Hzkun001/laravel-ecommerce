<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $products = Product::with('category')->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })->latest()->get();

        return view('frontend.home', compact('products'));
    }

    public function detail($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('frontend.detail', compact('product'));
    }
}
