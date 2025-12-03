<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{

    public function index($id)
    {
        $produk = Produk::findOrFail($id);

        return view('checkout', compact('produk'));
    }

    public function process(Request $request, $id)
    {
        $request->validate([
            'qty'         => 'required|integer|min:1',
            'alamat'      => 'required|string',
            'pembayaran'  => 'required|string',
            'total_harga' => 'required|numeric',
        ]);


        Order::create([
            'user_id'     => Auth::id(),
            'produk_id'   => $id,
            'qty'         => $request->qty,
            'total_harga' => $request->total_harga,
            'alamat'      => $request->alamat,
            'pembayaran'  => $request->pembayaran,
        ]);

         // Kurangi stok
        $produk = Produk::findOrFail($id);

        $produk->stok -= $request->qty;
        if ($produk->stok < 0) $produk->stok = 0;
        $produk->save();

        return redirect()->route('order.success')
            ->with('success', 'Pesanan berhasil dibuat!');
        }
}