@extends('layouts.app')


@section('content')
    <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg p-6">
        
        <h1 class="text-2xl font-bold mb-4">
            Halo, {{ Auth::user()->username }}
        </h1>

       
        <div class="flex flex-wrap gap-3 mb-4">
            <a href="{{ route('inventaris.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Tambah Barang
            </a>
            <a href="{{ route('ruangan.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                + Tambah Ruangan
            </a>
        </div>

        <form method="GET" action="{{ route('inventaris.index') }}" class="grid md:grid-cols-5 gap-3 mb-6">
            <input type="text" name="search" placeholder="Cari nama / kode barang..."
                   value="{{ request('search') }}"
                   class="border rounded px-3 py-2 col-span-2">

        <select name="tahun_dari" class="border rounded px-3 py-2">
            <option value="">Tahun Dari</option>
            @foreach($daftarTahun as $tahun)
                <option value="{{ $tahun }}" {{ request('tahun_dari') == $tahun ? 'selected' : '' }}>
                    {{ $tahun }}
                </option>
            @endforeach
        </select>

        <select name="tahun_sampai" class="border rounded px-3 py-2">
            <option value="">Tahun Sampai</option>
            @foreach($daftarTahun as $tahun)
                <option value="{{ $tahun }}" {{ request('tahun_sampai') == $tahun ? 'selected' : '' }}>
                    {{ $tahun }}
                </option>
            @endforeach
        </select>


            <div class="flex gap-2">
                <button class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-black w-full">
                    Filter
                </button>
                <a href="{{ route('inventaris.print', request()->query()) }}"
                   class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 text-center w-full">
                    Print
                </a>
            </div>
        </form>

        {{-- 🔹 TABLE --}}
        <div class="bg-white shadow rounded-lg">
            @if (session()->has('berhasilHapus'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        {{ session('berhasilHapus') }}
                </div>
            @endif
            @if (session()->has('successUpdate'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        {{ session('berhasilHapus') }}
                </div>
            @endif
            @if (session()->has('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        {{ session('success') }}
                </div>
            @endif
            <div class="overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <div class="min-w-[1200px]">
                        <table class="w-full text-sm border border-gray-300">
                            <thead class="bg-gray-200 sticky top-0 z-10">
                                <tr class="text-left">
                                    <th class="p-2 border whitespace-nowrap">No</th>
                                    <th class="p-2 border whitespace-nowrap">Kode</th>
                                    <th class="p-2 border whitespace-nowrap">Register</th>
                                    <th class="p-2 border whitespace-nowrap">Foto</th>
                                    <th class="p-2 border whitespace-nowrap">Nama Barang</th>
                                    <th class="p-2 border whitespace-nowrap">Merk/Type</th>
                                    <th class="p-2 border whitespace-nowrap">Tahun</th>
                                    <th class="p-2 border whitespace-nowrap">Ukuran</th>
                                    <th class="p-2 border whitespace-nowrap">Satuan</th>
                                    <th class="p-2 border whitespace-nowrap">Keadaan</th>
                                    <th class="p-2 border whitespace-nowrap">Jumlah Barang</th>
                                    <th class="p-2 border whitespace-nowrap">Jumlah Harga</th>
                                    <th class="p-2 border whitespace-nowrap">Ruangan</th>
                                    <th class="p-2 border whitespace-nowrap">Keterangan</th>
                                    <th class="p-2 border whitespace-nowrap text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inventaris as $i => $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2 border whitespace-nowrap">{{ $inventaris->firstItem() + $i }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->kode_barang }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->register }}</td>
                                    <td class="p-2 border whitespace-nowrap">
                                        <img src="{{ asset('storage/'. $item->barang->foto) }}" alt="foto_barang" width="60" height="60">
                                    </td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->barang->nama_barang }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->barang->merk_type }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->tahun_pembelian }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->barang->ukuran_konstruksi }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->barang->satuan }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->keadaan_barang }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->jumlah_barang }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ number_format($item->jumlah_harga, 0, ',', '.') }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->ruangan->nama_ruangan }}</td>
                                    <td class="p-2 border whitespace-nowrap">{{ $item->keterangan }}</td>
                                    <td class="p-2 border whitespace-nowrap text-center space-x-1">
                                        <a href="{{ route('inventaris.show', $item->id) }}"
                                           class="bg-blue-500 text-white px-2 py-1 rounded text-xs">Lihat</a>
                                        <a href="{{ route('inventaris.edit', $item->id) }}"
                                           class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Edit</a>
                                        <form action="{{ route('inventaris.destroy', $item->id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Hapus barang ini?')"
                                                    class="bg-red-600 text-white px-2 py-1 rounded text-xs" style="cursor: pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center p-4 text-gray-500">
                                        Data tidak ditemukan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            
        </div>


        {{-- 🔹 PAGINATION --}}
        <div class="mt-4">
            {{ $inventaris->withQueryString()->links() }}
        </div>

    </div>

@endsection
