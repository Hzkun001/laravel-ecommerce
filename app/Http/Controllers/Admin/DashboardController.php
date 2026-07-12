<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendapatan = Order::where('status', 'paid')->sum('total_price');
        $totalPesanan = Order::count();
        $totalProduk = Product::count();
        $totalPelanggan = User::where('role', 'customer')->count();

        return view('admin.dashboard.index', compact(
            'totalPendapatan',
            'totalPesanan',
            'totalProduk',
            'totalPelanggan'
        ));
    }
}
