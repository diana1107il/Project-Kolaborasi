<x-layouts.app title="Katalog Buku">

    <h1 class="text-3xl font-bold mb-6">Katalog Buku</h1>

    {{-- Pencarian --}}
    <form class="mb-6 flex gap-3" method="GET" action="">
        <input type="text" name="search"
            class="w-full p-3 border rounded-xl focus:ring focus:ring-green-300"
            placeholder="Cari buku...">

        <button class="px-5 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700">
            Cari
        </button>
    </form>

    {{-- List Buku --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @foreach($buku as $item)
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-3">

            {{-- Gambar --}}
            <img src="{{ asset('images/buku/'.$item->gambar) }}"
                class="w-full h-56 object-cover rounded-xl">

            {{-- Judul --}}
            <h3 class="text-lg font-semibold mt-3">{{ $item->judul }}</h3>

            {{-- Kategori --}}
            <p class="text-sm text-gray-600">{{ $item->kategori }}</p>
            
            {{-- Harga --}}
            <p class="text-sm text-gray-600">{{ $item->harga }}</p>


            {{-- Tombol detail --}}
            <a href="{{ route('siswa.detail', $item->id) }}"
                class="block mt-3 bg-green-600 text-white px-4 py-2 rounded-xl text-center hover:bg-green-700">
                Lihat Detail
            </a>

             <a href="{{ url('/checkout/'.$item->id) }}" 
       class="btn-aksi btn-checkout">Checkout</a>
        </div>
        @endforeach

    </div>

</x-layouts.app>
