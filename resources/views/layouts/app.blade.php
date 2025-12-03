<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','BookStoreX')</title>

    <!-- Font & Style -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pink-style.css') }}">

<style>
    body {
        background: #fdf2f8;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }

    .page-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        color: #db2777;
        margin-bottom: 25px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .card-custom {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        padding: 20px;
    }

    .btn-pink {
        background: #ec4899;
        color: white;
        border-radius: 8px;
        padding: 8px 16px;
        border: none;
    }

    .btn-pink:hover {
        background: #db2777;
    }

    .btn-light-custom {
        background: #f3f4f6;
        border-radius: 8px;
        padding: 8px 16px;
    }
</style>
</head>

<body data-theme="minimal">

<!-- FULL WIDTH TANPA BATAS -->
<div class="w-100 m-0 p-0">
    @if(session('success'))
        <div class="alert alert-success text-center rounded-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>


<!-- Modal Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" id="deleteForm">
        @csrf
        @method('DELETE')

    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function confirmDelete(url){
        const form = document.getElementById('deleteForm');
        form.action = url;

        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>

@stack('scripts')
</body>
</html>
