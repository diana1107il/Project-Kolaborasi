@extends('layouts.app')

@section('title', 'Order Success')

@section('content')

<div style="
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 75vh;
    padding: 0;
    margin: 0;
">
    <div class="card p-5 text-center shadow-lg"
         style="
            max-width: 500px;
            width: 90%;
            border-radius: 25px;
            background: #eef4ff;
            border: none;
         ">
        <h3 class="mb-3" 
            style="color: #1e40af; font-weight:700; letter-spacing:1px;">
            Pesanan Berhasil Dibuat!
        </h3>

        <p class="mb-4" style="font-size: 16px; color:#334155;">
            Terima kasih telah melakukan pesanan.<br>
            Pesanan kamu sedang diproses.
        </p>

        <a href="{{ route('produk.index') }}" 
           class="btn w-100"
           style="background:#3b82f6; color:white; border:none; padding:12px; font-size:16px; border-radius:12px;">
            Kembali ke Beranda
        </a>
    </div>
</div>

@endsection
