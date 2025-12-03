<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        if (Auth::user()->level === 'admin') {
            $orders = Order::orderBy('id', 'desc')->get();
        } else {
            $orders = Order::where('user_id', Auth::id())
                           ->orderBy('id', 'desc')
                           ->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);

        if (Auth::user()->level !== 'admin' && $order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak punya akses melihat pesanan ini.');
        }

        return view('orders.show', compact('order'));
    }
}
