@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<style>
    body {
        background-color: #E8F7EF;
    }

    .checkout-card {
        background: #F8FFFB;
        padding: 30px;
        border-radius: 15px;
        max-width: 600px;
        margin: auto;
        box-shadow: 0px 4px 14px rgba(0,0,0,0.08);
        border: 2px solid #BEE3C1;
    }

    .checkout-title {
        text-align: center;
        color: #2E5A46;
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    label {
        font-weight: 600;
        color: #2E5A46;
    }

    input, textarea, select {
        border: 2px solid #A8DFC6;
        border-radius: 10px;
        padding: 10px;
        background: white;
    }

    input:focus, textarea:focus, select:focus {
        border-color: #3B6B55;
        outline: none;
    }

    .btn-pesan {
        background: #3B6B55;
        color: white;
        padding: 12px;
        width: 100%;
        border-radius: 10px;
        border: none;
        font-size: 16px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-pesan:hover {
        background: #2F4F40;
    }

    .harga-text {
        font-size: 18px;
        font-weight: 600;
        color: #2E5A46;
    }
</style>

<div class="container mt-4">

    <div class="checkout-card">

        <h2 class="checkout-title">Checkout</h2>

        <h4 style="color:#2E5A46;">{{ $produk->nama_produk }}</h4>
        <p class="harga-text">Harga: Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>

        <input type="hidden" id="harga" value="{{ $produk->harga }}">

        <form action="{{ route('checkout.process', $produk->id) }}" method="POST">
            @csrf

            {{-- Jumlah --}}
            <div class="mb-3">
                <label>Jumlah Buku</label>
                <input type="number" id="qty" name="qty" class="form-control" min="1" value="1" required>
            </div>

            {{-- Total Harga --}}
            <div class="mb-3">
                <label>Total Harga</label>
                <input type="text" id="total" name="total" class="form-control" readonly>
            </div>

            {{-- Alamat --}}
            <div class="mb-3">
                <label>Alamat Pengiriman</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            {{-- Pembayaran --}}
            <div class="mb-3">
                <label>Metode Pembayaran</label>
                <select name="pembayaran" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="COD">COD</option>
                    <option value="BRI">Bank BRI</option>
                    <option value="DANA">DANA</option>
                    <option value="OVO">OVO</option>
                </select>
            </div>

            {{-- Total harga untuk server --}}
            <input type="hidden" id="total_harga" name="total_harga">

            <button type="submit" class="btn btn-pesan">BUAT PESANAN</button>
            <button type="button" class="btn btn-secondary mt-2" onclick="window.history.back();">KEMBALI</button>
        </form>

    </div>
</div>

{{-- Script Hitung Total --}}
<script>
function hitungTotal() {
    let harga = parseInt(document.getElementById('harga').value);
    let qty = parseInt(document.getElementById('qty').value);

    if (qty < 1 || isNaN(qty)) qty = 1;

    let total = harga * qty;

    // tampilkan
    document.getElementById('total').value = "Rp " + total.toLocaleString('id-ID');

    // hidden untuk server
    document.getElementById('total_harga').value = total;
}

document.addEventListener('DOMContentLoaded', hitungTotal);
document.getElementById('qty').addEventListener('input', hitungTotal);
</script>

@endsection
