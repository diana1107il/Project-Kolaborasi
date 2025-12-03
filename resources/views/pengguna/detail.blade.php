@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4" style="font-weight:700;">Detail Produk</h2>

    <div class="row mt-4">

        <div class="col-md-4">

            @if ($produk->gambar && file_exists(public_path('images/' . $produk->gambar)))
                <img src="{{ asset('images/' . $produk->gambar) }}" 
                     class="img-fluid rounded shadow-sm" 
                     style="width:100%; height:350px; object-fit:cover;">
            @else
                <img src="https://via.placeholder.com/400x350?text=Tidak+Ada+Gambar"
                     class="img-fluid rounded shadow-sm">
            @endif

        </div>

        <div class="col-md-8">

            <h3 style="font-weight:700; color:#374151;">
                {{ $produk->nama_produk }}
            </h3>

            <p class="mt-2">
                <strong>Kategori:</strong> {{ $produk->kategori }}
            </p>

            <p>
                <strong>Harga:</strong> 
                <span style="color:#16a34a; font-weight:bold;">
                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                </span>
            </p>

            <p class="mt-3" style="font-size:16px; line-height:1.6;">
                {{ $produk->deskripsi ?? 'Tidak ada deskripsi produk.' }}
            </p>

            <hr>

            <a href="{{ route('produk.index') }}" class="btn btn-secondary mt-2">
                Kembali
            </a>

        </div>

    </div>

</div>
@endsection
