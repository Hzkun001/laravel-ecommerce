<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Get all orders, latest first, sort 'paid' to the top if needed?
        // Actually, the tutorial says "memastikan pesanan customer otomatis muncul paling atas dengan status 'PAID'"
        // A simple way is to sort by created_at DESC or sort by status = paid first
        $orders = Order::with('items.product')->orderByRaw("
            CASE status
                WHEN 'paid' THEN 1
                WHEN 'unpaid' THEN 2
                WHEN 'shipped' THEN 3
                WHEN 'completed' THEN 4
                WHEN 'cancelled' THEN 5
                ELSE 6
            END
        ")->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }
}
