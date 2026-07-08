@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-white">Daftar Produk Tersedia</h2>

    <div class="row">
        @foreach($data_produk as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm bg-white text-dark">

                    {{-- Bagian Gambar Produk --}}
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             class="card-img-top"
                             alt="{{ $item->nama_produk }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Tidak+Ada+Foto"
                             class="card-img-top"
                             alt="No Image"
                             style="height: 200px; object-fit: cover;">
                    @endif

                    {{-- Bagian Informasi Produk --}}
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold">
                            {{ $item->nama_produk }}
                        </h5>

                        <h6 class="text-muted">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </h6>

                        <p class="card-text">{{ $item->deskripsi }}</p>

                        <p class="mt-auto">
                            <strong>Stok:</strong> {{ $item->stok }}
                        </p>

                        {{-- Form Pembelian (Akan Muncul Jika Sudah Login) --}}
                        @auth
                            <form action="{{ route('order.store') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $item->id }}">

                                <div class="mb-2">
                                    <label class="form-label small font-weight-bold">Jumlah</label>
                                    <input type="number" 
                                           name="jumlah" 
                                           value="1" 
                                           min="1" 
                                           max="{{ $item->stok }}" 
                                           class="form-control" 
                                           required>
                                </div>

                                <button type="submit" 
                                        class="btn btn-success w-100" 
                                        {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                    {{ $item->stok > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                                </button>
                            </form>
                        @else
                            {{-- Jika Belum Login, Diarahkan ke Tombol Login --}}
                            <div class="mt-3">
                                <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                    Login untuk Membeli
                                </a>
                            </div>
                        @endauth

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection