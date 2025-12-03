@extends('layouts.app')

@section('title', $produk->nama_produk)

@section('content')

<style>
    .detail-container {
        background: #ffffff;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .detail-title {
        font-size: 28px;
        font-weight: 700;
        color: #2e3a2f; 
    }

    .detail-category {
        background: #dfe6d9;
        color: #3c4a37;
        font-size: 13px;
        padding: 6px 14px;
        border-radius: 20px;
        display: inline-block;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .detail-price {
        font-size: 24px;
        font-weight: 700;
        color: #2e3a2f;
        margin-bottom: 15px;
    }

    .detail-description {
        font-size: 15px;
        color: #3a3a3a; 
        line-height: 1.6;
    }

    .btn-sage {
        background: #577b47;
        color: white;
        padding: 8px 18px;
        border-radius: 10px;
        border: none;
    }

    .btn-sage:hover {
        background: #47663b;
        color: #fff;
    }

    .btn-back {
        background: #3b6df2;
        color: #fff;
        padding: 8px 18px;
        border-radius: 10px;
        border: none;
    }

    .btn-back:hover {
        background: #2b55c9;
        color: white;
    }
</style>


<div class="row">

    <div class="col-md-6">
        <div class="detail-card p-3 mb-3">
            <img src="{{ asset('images/'.$produk->gambar) }}" 
                 class="w-100" 
                 style="height:420px;object-fit:cover;border-radius:14px;">
        </div>
    </div>

    <div class="col-md-6">
        <div class="detail-card p-4">

            <h2 class="produk-title">{{ $produk->nama_produk }}</h2>

            <span class="produk-kategori">{{ $produk->kategori }}</span>

            <div class="produk-harga">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </div>
            <p><strong>Stok:</strong> {{ $produk->stok }}</p>

            <p class="produk-deskripsi">
                {{ $produk->deskripsi }}
            </p>

            <hr>

            <div class="mt-4 d-flex gap-2">

                <a href="{{ route('produk.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
