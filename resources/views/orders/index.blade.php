@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Daftar Pesanan</h2>

    <p>
        <span class="badge bg-info">
            Anda login sebagai: <strong>{{ Auth::user()->level }}</strong>
        </span>
    </p>

    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>Rp {{ number_format($order->total_harga) }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>

                    <td>
                        @if(Auth::user()->level === 'admin' || Auth::id() == $order->user_id)
                            <a href="{{ url('/orders/' . $order->id) }}" class="btn btn-info btn-sm">
                                Detail
                            </a>
                        @else
                            <span class="badge bg-secondary">Tidak diizinkan</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
