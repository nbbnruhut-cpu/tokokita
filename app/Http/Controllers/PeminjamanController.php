<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function create($id)
    {
        $buku = Buku::findOrFail($id);
        return view('peminjaman.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'durasi' => 'required|integer|min:1'
        ]);

        $biaya = 0;

        if ($request->durasi > 3) {
            $hariEkstra = $request->durasi - 3;
            $biaya = $hariEkstra * 2000;
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'durasi' => $request->durasi,
            'biaya' => $biaya,
            'status' => 'Menunggu Konfirmasi Pustakawan'
        ]);

        return redirect('/peminjaman-saya')
            ->with('success', 'Peminjaman berhasil.');
    }

    public function index()
    {
        $peminjaman = Peminjaman::where(
            'user_id',
            Auth::id()
        )->with('buku')->get();

        return view(
            'peminjaman.index',
            compact('peminjaman')
        );
    }

    public function admin()
    {
        $peminjaman = Peminjaman::with('buku', 'user')->get();

        return view(
            'peminjaman.admin',
            compact('peminjaman')
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        $pinjam->status = $request->status;
        $pinjam->save();

        return back()->with('success', 'Status berhasil diubah.');
    }
}