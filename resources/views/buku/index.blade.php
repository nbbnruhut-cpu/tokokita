
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Buku</h4>

            <div>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-light">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('buku.pdf') }}" class="btn btn-success">
                        Export PDF
                    </a>

                    @can('isPustakawan')
                        <a href="{{ route('buku.create') }}" class="btn btn-light">
                            + Tambah Buku
                        </a>
                    @endcan

                    <form action="{{ route('logout') }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        <button class="btn btn-danger">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        <div class="card-body">

            @auth
                @if(Auth::user()->role == 'pustakawan')
                    <div class="alert alert-success">
                        Halo Pustakawan,
                        <strong>{{ Auth::user()->name }}</strong> 👋
                    </div>
                @elseif(Auth::user()->role == 'anggota')
                    <div class="alert alert-info">
                        Halo Anggota,
                        <strong>{{ Auth::user()->name }}</strong> 👋
                    </div>
                @endif
            @endauth

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if($bukus->count() > 0)

                <div class="row">

                    @foreach($bukus as $buku)

                        <div class="col-md-4 mb-4">

                            <div class="card shadow-sm h-100 p-3">

                                @if($buku->sampul_buku)
                                    <img src="{{ asset('storage/'.$buku->sampul_buku) }}"
                                         class="card-img-top mb-3"
                                         style="height:250px; object-fit:cover;">
                                @else
                                    <img src="https://via.placeholder.com/300x250?text=No+Cover"
                                         class="card-img-top mb-3"
                                         style="height:250px; object-fit:cover;">
                                @endif

                                <h3 class="fw-bold">
                                    {{ $buku->judul }}
                                </h3>

                                <h5 class="text-secondary">
                                    {{ $buku->pengarang }}
                                </h5>

                                <p class="mt-3">
                                    {{ $buku->sinopsis }}
                                </p>

                                <p>
                                    <strong>Tahun:</strong>
                                    {{ $buku->tahun_terbit }}
                                </p>

                                {{-- Tombol Pinjam untuk Anggota --}}
                                @auth
                                    @if(Auth::user()->role == 'anggota')
                                        <a href="{{ url('/pinjam/'.$buku->id) }}"
                                           class="btn btn-success mb-3">
                                            Pinjam Buku
                                        </a>
                                    @endif
                                @endauth

                                {{-- Tombol Edit dan Hapus untuk Pustakawan --}}
                                @can('isPustakawan')
                                    <div class="mt-3">

                                        <a href="{{ route('buku.edit', $buku->id) }}"
                                           class="btn btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('buku.destroy', $buku->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                @endcan

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="alert alert-info text-center">
                    Data buku masih kosong.
                </div>

            @endif

        </div>
    </div>

</div>

</body>
</html>

