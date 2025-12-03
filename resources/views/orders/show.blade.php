@extends('layouts.app')

@section('content')
<style>
    .order-header {
        background: linear-gradient(135deg, #fff7d1, #ffe9a3);
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        margin-bottom: 25px;
    }

    .order-header h2 {
        font-weight: 800;
        color: #6b5300;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .order-card {
        border-radius: 15px;
        background: #ffffff;
        border-left: 5px solid #d4b100;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    .order-card p {
        font-size: 15px;
        margin: 6px 0;
    }

    .order-table {
        border-radius: 15px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    .order-table thead {
        background: #fff4c2;
        color: #6b5300;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .badge-success {
        background: #d9ffdf;
        color: #0b7a19;
        border: 1px solid #4dd168;
    }

    .badge-pending {
        background: #fff6d5;
        color: #947400;
        border: 1px solid #ffd451;
    }

    .badge-cancel {
        background: #ffe0e0;
        color: #9e0000;
        border: 1px solid #ff8484;
    }
</style>

<div class="container">

    <div class="order-header">
        <h2>Detail Pesanan #{{ $order->id }}</h2>
    </div>

    <div class="card order-card mb-4">
        <div class="card-body">

            <p><strong>Total Harga:</strong> 
                <span style="color:#6b5300; font-weight:700;">
                    Rp {{ number_format($order->total_harga) }}
                </span>
            </p>

            <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at }}</p>
        </div>
    </div>

    <h4 style="font-weight:800; color:#6b5300; text-transform:uppercase;">Item yang Dibeli</h4>

    <div class="order-table mt-3">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->buku->nama_produk }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>Rp {{ number_format($item->harga) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
