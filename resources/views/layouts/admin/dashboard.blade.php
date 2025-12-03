<x-layouts.app title="Dashboard Admin">

    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="text-xl font-semibold">Total Buku</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalBuku }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="text-xl font-semibold">Total Siswa</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalSiswa }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="text-xl font-semibold">Transaksi Hari Ini</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalTransaksi }}</p>
        </div>

    </div>

    {{-- Tabel Data Buku --}}
    <div class="bg-white p-6 rounded-2xl shadow mt-8">
        <div class="flex justify-between mb-4">
            <h2 class="text-2xl font-semibold">Data Buku</h2>

            <a href="{{ route('buku.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
                + Tambah Buku
            </a>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="p-3">No</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($buku as $index => $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $index + 1 }}</td>
                    <td class="p-3">{{ $item->judul }}</td>
                    <td class="p-3">{{ $item->kategori }}</td>
                    <td class="p-3">{{ $item->stok }}</td>

                    <td class="p-3 flex gap-2">
                        <a href="{{ route('buku.edit', $item->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded-lg">Edit</a>

                        <form action="{{ route('buku.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Hapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded-lg">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</x-layouts.app>
