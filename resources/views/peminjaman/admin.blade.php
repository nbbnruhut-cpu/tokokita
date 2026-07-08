
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Peminjaman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4 class="mb-0">Manajemen Peminjaman Buku</h4>

            <a href="{{ route('buku.index') }}"
               class="btn btn-light">
                Kembali
            </a>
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
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($peminjaman as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ $p->buku->judul }}</td>
                            <td>{{ $p->durasi }} Hari</td>
                            <td>
                                Rp {{ number_format($p->biaya,0,',','.') }}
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

                            <td>
                                <form action="{{ url('/ubah-status/'.$p->id) }}"
                                      method="POST">
                                    @csrf

                                    <select name="status"
                                            class="form-select mb-2">

                                        <option value="Menunggu Konfirmasi Pustakawan"
                                            {{ $p->status == 'Menunggu Konfirmasi Pustakawan' ? 'selected' : '' }}>
                                            Menunggu Konfirmasi
                                        </option>

                                        <option value="Sedang Dipinjam"
                                            {{ $p->status == 'Sedang Dipinjam' ? 'selected' : '' }}>
                                            Sedang Dipinjam
                                        </option>

                                        <option value="Sudah Dikembalikan"
                                            {{ $p->status == 'Sudah Dikembalikan' ? 'selected' : '' }}>
                                            Sudah Dikembalikan
                                        </option>

                                    </select>

                                    <button class="btn btn-primary btn-sm">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>

            @else

                <div class="alert alert-info text-center">
                    Belum ada data peminjaman.
                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>

