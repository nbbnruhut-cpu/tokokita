<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Riwayat pesanan customer
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('produk')
            ->latest()
            ->get();

        return view('order.index', compact('orders'));
    }

    // Membeli produk
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($request->jumlah > $produk->stok) {
            return back()->with(
                'error',
                'Stok produk tidak mencukupi.'
            );
        }

        $total = $produk->harga * $request->jumlah;

        Order::create([
            'user_id' => auth()->id(),
            'produk_id' => $produk->id,
            'jumlah' => $request->jumlah,
            'total_harga' => $total,
            'status' => 'Menunggu Pembayaran'
        ]);

        $produk->decrement('stok', $request->jumlah);

        return redirect('/order')
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Halaman admin
    public function adminIndex()
    {
        $orders = Order::with(['user', 'produk'])
            ->latest()
            ->get();

        return view('order.admin', compact('orders'));
    }

    // Update status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $request->status
        ]);

        return back()
            ->with('success', 'Status berhasil diperbarui.');
    }
}