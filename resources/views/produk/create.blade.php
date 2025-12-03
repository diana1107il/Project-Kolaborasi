@extends('layouts.app')

@section('content')
<div class="container mt-4">

<style>
    body {
        background-color: #E8F7EF; 
    }

    .create-container {
        background: #F3FFF9;
        padding: 30px;
        border-radius: 20px;
        max-width: 900px;
        margin: auto;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        border: 3px solid #A8DFC6;
    }

    .create-title {
        text-align: center;
        color: #3B6B55;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    input,
    textarea,
    select {
        border: 2px solid #A8DFC6;
        border-radius: 10px;
        padding: 8px;
        width: 100%;
        background: #ffffff;
        margin-bottom: 12px;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: #3B6B55;
        outline: none;
    }

    .btn-submit {
        background: #3B6B55;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        width: 200px;
    }

    .btn-submit:hover {
        background: #2F5746;
    }

    .btn-back {
        background: #A8DFC6;
        color: #3B6B55;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        width: 200px;
    }

    .btn-back:hover {
        background: #8FCEB8;
    }
</style>


    <div class="card shadow-lg p-4" style="border-radius: 18px; border: none; background:#ffffffd9;">
        
        <h2 class="text-center mb-4" 
            style="font-weight: 700; color:#db2777; letter-spacing:1px;">
            + Tambah Buku Baru
        </h2>

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm" style="border-radius:10px;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Buku</label>
                <input type="text" name="nama_produk" class="form-control" style="border-radius:10px;" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori" class="form-control" style="border-radius:10px;" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" style="border-radius:10px;" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Produk</label>
                <input type="file" name="gambar" class="form-control" style="border-radius:10px;" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Stok Buku</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-control" style="border-radius:10px;">
                    <option value="Novel">Novel</option>
                    <option value="Komik">Komik</option>
                    <option value="Pelajaran">Pelajaran</option>
                    <option value="Biografi">Biografi</option>
                </select>
            </div>



            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('produk.index') }}" class="btn btn-secondary px-4" style="border-radius:10px;">
                    Kembali
                </a>

                <button type="submit" class="btn px-4" style="background:#ec4899; color:white; border-radius:10px;">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
