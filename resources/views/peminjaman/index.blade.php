
<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman Saya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Peminjaman Saya</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($peminjaman->count() > 0)

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->buku->judul }}</td>
                            <td>{{ $p->buku->pengarang }}</td>
                            <td>{{ $p->durasi }} Hari</td>
                            <td>
                                Rp {{ number_format($p->biaya, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($p->status == 'Menunggu Konfirmasi Pustakawan')
                                    <span class="badge bg-warning text-dark">
                                        {{ $p->status }}
                                    </span>
                                @elseif($p->status == 'Sedang Dipinjam')
                                    <span class="badge bg-primary">
                                        {{ $p->status }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $p->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            @else

                <div class="alert alert-info text-center">
                    Anda belum melakukan peminjaman buku.
                </div>

            @endif

            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                Kembali ke Daftar Buku
            </a>

        </div>
    </div>

</div>

</body>
</html>

