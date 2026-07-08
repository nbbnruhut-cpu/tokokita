@extends('layouts.app')

@section('title', 'Manajemen Order')

@section('content')

<h2 class="mb-4">Manajemen Order Produk</h2>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Pelanggan</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($orders as $item)
        <tr>
            <td>{{ $item->user->name }}</td>
            <td>{{ $item->produk->nama_produk }}</td>
            <td>{{ $item->jumlah }}</td>
            <td>
                Rp {{ number_format($item->total_harga,0,',','.') }}
            </td>
            <td>
                <form action="/admin/order/{{ $item->id }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <select name="status"
                            class="form-select mb-2">
                        <option value="Menunggu Pembayaran">
                            Menunggu Pembayaran
                        </option>

                        <option value="Diproses">
                            Diproses
                        </option>

                        <option value="Dikirim">
                            Dikirim
                        </option>

                        <option value="Selesai">
                            Selesai
                        </option>
                    </select>

                    <button class="btn btn-primary btn-sm">
                        Update
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">
                Belum ada order.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection