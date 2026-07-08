<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-8 mx-auto">

        <div class="card-header bg-warning">
            <h4>Edit Buku</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
<form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Judul Buku</label>
        <input
            type="text"
            name="judul"
            value="{{ old('judul', $buku->judul) }}"
            class="form-control @error('judul') is-invalid @enderror">

        @error('judul')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Pengarang</label>
        <input
            type="text"
            name="pengarang"
            value="{{ old('pengarang', $buku->pengarang) }}"
            class="form-control @error('pengarang') is-invalid @enderror">

        @error('pengarang')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun Terbit</label>
        <input
            type="number"
            name="tahun_terbit"
            value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
            class="form-control @error('tahun_terbit') is-invalid @enderror">

        @error('tahun_terbit')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Sinopsis</label>
        <textarea
            name="sinopsis"
            rows="4"
            class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis', $buku->sinopsis) }}</textarea>

        @error('sinopsis')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

   <div class="mb-3">
    <label class="form-label">Sampul Buku</label>

    @if($buku->sampul_buku)
        <div class="mb-2">
            <img src="{{ asset('storage/'.$buku->sampul_buku) }}"
                 width="150"
                 class="img-thumbnail">
        </div>
    @endif

    <input
        type="file"
        name="sampul_buku"
        class="form-control @error('sampul_buku') is-invalid @enderror">

    @error('sampul_buku')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

    <button type="submit" class="btn btn-warning">
        Update
    </button>

    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
