@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')
<div class="register-wrapper">
    <div class="register-card">
        @if ($errors->any())
    <div style="background:#ffdddd; padding:10px; border-radius:8px; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="register-header">
            <h3>Registrasi Akun</h3>
        </div>

        <div class="register-body">
            <form action="{{ route('register.post') }}" method="POST">
            @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="kelamin" class="form-control" required>
                        <option disabled selected>Pilih jenis kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat" required>
                </div>

                <div class="form-group">
                    <label>Level</label>
                    <select name="level" class="form-control" required>
                        <option disabled selected>Pilih level pengguna</option>
                        <option value="admin">Admin</option>
                        <option value="pengguna">Pengguna</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary-full">Daftar</button>

                <a href="{{ route('login') }}" class="btn-secondary-full">

                    Kembali ke Login
                </a>
            </form>
        </div>

    </div>
</div>
@endsection



{{-- STYLE HARUS DILUAR SECTION --}}
<style>
    body {
        background: #e9f1ff !important;
    }

    .register-wrapper {
        min-height: 90vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .register-card {
        width: 450px;
        background: #ffffff;
        padding: 25px 30px;
        border-radius: 15px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    }

    .register-header {
        background: #2f80ed;
        color: white;
        padding: 12px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #bcd6f7;
        border-radius: 8px;
        background: #f9fcff;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #2f80ed;
        outline: none;
        background: #ffffff;
    }

    .btn-primary-full {
        width: 100%;
        padding: 12px;
        background: #2f80ed;
        color: white;
        font-weight: bold;
        border-radius: 8px;
        border: none;
        display: block;
        text-align: center;
        margin-top: 10px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-primary-full:hover {
        background: #1764c4;
    }

    .btn-secondary-full {
        width: 100%;
        padding: 12px;
        background: #d7e8ff;
        color: #0f4ba2;
        font-weight: bold;
        border-radius: 8px;
        display: block;
        text-align: center;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-secondary-full:hover {
        background: #c4ddff;
    }
</style>
