@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')

<h2 class="mb-4">Riwayat Pesanan Saya</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($orders as $item)
        <tr>
            <td>{{ $item->produk->nama_produk }}</td>
            <td>{{ $item->jumlah }}</td>
            <td>
                Rp {{ number_format($item->total_harga,0,',','.') }}
            </td>
            <td>{{ $item->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">
                Belum ada pesanan.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection