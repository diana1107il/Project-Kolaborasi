@extends('layouts.app')

@section('title','Daftar Buku')

@section('content')
<style>
    body {
        background: #cdd2d6ff;
    }

    .navbar {
        background: #0A3D62 !important;
        padding: 10px 15px;
    }

    .navbar h1 {
        color: white;
        font-weight: bold;
    }

    .btn-sage {
        background: white;
        color: #0A3D62;
        border-radius: 8px;
        padding: 6px 14px;
        font-weight: 600;
        border: none;
    }

    .page-title {
        color: #0A3D62;
        font-size: 26px;
        font-weight: 700;
    }


    .buku-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }


    .buku-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 15px;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        text-align: center;
    }

    .buku-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .buku-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        border-radius: 12px;
    }

    .buku-name {
        font-size: 16px;
        font-weight: bold;
        margin-top: 10px;
    }

    .buku-cat {
        font-size: 13px;
        color: #888;
        margin-bottom: 5px;
        height: 38px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .buku-price {
        font-size: 18px;
        font-weight: bold;
        color: #0A3D62;
        margin-top: 10px;
    }

    .btn-group-rapi {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin-top: 10px;
    }

    .btn-aksi {
        padding: 6px 14px;
        font-size: 12px;
        border-radius: 6px;
        font-weight: 600;
        min-width: 78px; 
        text-align: center;
    }

    .btn-detail {
        background: #0A3D62;
        color: white;
    }

    .btn-edit {
        background: #f1c40f;
        color: #333;
    }

    .btn-hapus {
        background: #e74c3c;
        color: white;
        border: none;
    }

    .btn-checkout {
        background: #0A3D62;
        color: white;
    }

    .buku-grid {
    width: 100%;
    padding: 0 20px;
}

.btn-kategori {
    background: #ffffff;
    color: #0a3d62;
    border: none;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 25px;
    box-shadow: 0 2px 6px rgba(255,255,255,0.3);
    transition: 0.3s ease;
    margin-left: 6px;
}

.btn-kategori:hover {
    background: #f1f1f1;
    color: #0a3d62;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}

.btn-kategori.active {
    background: #ffdd59;
    color: #000;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
}

.btn-logout {
    background: #333396ff;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

.btn-home {
    background: #333396ff;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}


</style>



<nav class="navbar sticky-top" style="background:#0a3d62; padding: 15px 0;">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="text-white m-0">BookStoreX</h1>
        </div>

        <div class="d-flex justify-content-end mt-2">

            <div class="btn-group" role="group">

                <a href="{{ route('produk.index') }}" 
                    class="btn btn-kategori {{ !isset($kategori) ? 'active' : '' }}">
                    Semua
                </a>

                <a href="{{ route('produk.kategori', 'Cerpen') }}" 
                    class="btn btn-kategori {{ (isset($kategori) && $kategori=='Cerpen') ? 'active' : '' }}">
                    Cerpen
                </a>

                <a href="{{ route('produk.kategori', 'Novel') }}" 
                    class="btn btn-kategori {{ (isset($kategori) && $kategori=='Novel') ? 'active' : '' }}">
                    Novel
                </a>

                <a href="{{ route('produk.kategori', 'Komik') }}" 
                    class="btn btn-kategori {{ (isset($kategori) && $kategori=='Komik') ? 'active' : '' }}">
                    Komik
                </a>

                <a href="{{ route('produk.kategori', 'Bisnis') }}" 
                    class="btn btn-kategori {{ (isset($kategori) && $kategori=='Bisnis') ? 'active' : '' }}">
                    Bisnis
                </a>
                
                <a href="{{ route('produk.kategori', 'Teknologi') }}" 
                    class="btn btn-kategori {{ (isset($kategori) && $kategori=='Teknologi') ? 'active' : '' }}">
                    Teknologi
                </a>

            </div>
        </div>
    </div>
    </div>
    
</nav>

<div class="container mt-2">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>


<div class="container-fluid">
    <form method="POST" action="{{ route('home') }}">
        @csrf
        <button type="submit" class="btn-home">Home</button>
    </form>
</div>

<div class="container-fluid mt-4">


    <div class="d-flex justify-content-between align-items-center">
        <h3 class="page-title">Daftar Buku</h3>
    </div>

</div>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('produk.create') }}" class="btn-sage">+ Baru</a>
    </div>

    <div class="buku-grid">

        @forelse($buku as $p)
        <div class="buku-card">

            <img src="{{ asset('images/'.$p->gambar) }}" class="buku-img">

            <div class="buku-name">{{ $p->nama_produk }}</div>
            <div class="buku-cat">{{ $p->kategori }}</div>

            {{-- Tambah bagian stok di sini --}}
            <p><strong>Stok:</strong> {{ $p->stok }}</p>

            <div class="buku-cat">{{ $p->deskripsi }}</div>

            <div class="buku-price">Rp {{ number_format($p->harga,0,',','.') }}</div>

    <div class="btn-group-rapi">

        <a href="{{ route('produk.show',$p->id) }}" 
       class="btn-aksi btn-detail">Detail</a>

        <a href="{{ url('/checkout/'.$p->id) }}" 
       class="btn-aksi btn-checkout">Checkout</a>

    </div>


        </div>
        @empty
            <div class="alert alert-info text-center">Belum ada produk.</div>
        @endforelse

    </div>
</div>

@endsection
