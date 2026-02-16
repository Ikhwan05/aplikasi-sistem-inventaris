@extends('layouts.app')

@section('title', 'Tambah Ruangan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-700">Manajemen Data Ruangan</h1>
        <p class="text-gray-500 text-sm mt-1">Tambah dan kelola ruangan inventaris</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">

        {{-- FORM TAMBAH RUANGAN --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">Tambah Ruangan</h2>

            <form action="{{ route('ruangan.store') }}" method="POST" class="space-y-4">
                @csrf
                
                    @if (session()->has('berhasil'))
                        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">
                            {{ session('berhasil') }}
                        </div>
                    @endif

                <div>
                    <label class="block text-sm font-medium text-gray-600">Nama Ruangan</label>
                    <input type="text" name="nama_ruangan" required
                           class="w-full border rounded px-3 py-2 mt-1 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                    Simpan Ruangan
                </button>

                <a href="{{ route('inventaris.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Kembali</a>
            </form>
        </div>

        {{-- LIST RUANGAN --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">Daftar Ruangan</h2>

            <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2">
                 @if (session()->has('berhasilHapus'))
                        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">
                            {{ session('berhasilHapus') }}
                        </div>
                    @endif
                @forelse($ruangan as $r)
                    <div class="flex justify-between items-center border rounded p-3 bg-gray-50">
                        <div>
                            <p class="font-semibold text-gray-700">{{ $r->nama_ruangan }}</p>
                            @if($r->keterangan)
                                <p class="text-sm text-gray-500">{{ $r->keterangan }}</p>
                            @endif
                        </div>

                        <form action="{{ route('ruangan.destroy', $r->id) }}" method="POST"
                              onsubmit="return confirm('Yakin mau hapus ruangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada data ruangan.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection

