
<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Form Peminjaman Buku</h4>
        </div>

        <div class="card-body">

            <h5>{{ $buku->judul }}</h5>
            <p>Pengarang : {{ $buku->pengarang }}</p>

            <form action="{{ route('peminjaman.store') }}"
                  method="POST">
                @csrf

                <input type="hidden"
                       name="buku_id"
                       value="{{ $buku->id }}">

                <div class="mb-3">
                    <label class="form-label">
                        Durasi Peminjaman (Hari)
                    </label>

                    <input type="number"
                           name="durasi"
                           class="form-control"
                           min="1"
                           required>
                </div>

                <button class="btn btn-success">
                    Pinjam Buku
                </button>

                <a href="{{ route('buku.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>

</div>

</body>
</html>

