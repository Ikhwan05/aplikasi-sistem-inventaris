@extends('layouts.app')

@section('title', 'Edit Data')

@section('content')
<div class="bg-white shadow-lg rounded-lg w-full max-w-4xl p-8 mx-auto">
    <h1 class="text-2xl font-bold mb-6 border-b pb-2">Edit Data Inventaris</h1>

    <form action="{{ route('inventaris.update', $inventaris->id) }}" method="POST" class="grid grid-cols-2 gap-5" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- KODE BARANG (TIDAK BISA DIUBAH) --}}
        <div>
            <label class="block text-sm font-medium">Kode Barang</label>
            <input type="text" value="{{ $inventaris->barang->kode_barang }}" disabled
                   class="w-full border rounded px-3 py-2 mt-1 bg-gray-100">
            @error('kode_barang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- REGISTER (TIDAK BISA DIUBAH) --}}
        <div>
            <label class="block text-sm font-medium">Register</label>
            <input type="text" value="{{ $inventaris->register }}" disabled
                   class="w-full border rounded px-3 py-2 mt-1 bg-gray-100">
            @error('register')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Foto Barang</label>
            <input type="file" name="foto" accept="image/*"
                onchange="previewImage(event)"
                class="w-full border rounded px-3 py-2 mt-1">

            @if($inventaris->barang->foto)
                <img id="preview"
                    src="{{ asset('storage/'.$inventaris->barang->foto) }}"
                    class="mt-3 w-40 rounded shadow"/>
            @else
                <img id="preview" class="mt-3 w-40 rounded shadow hidden"/>
            @endif
            @error('foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- NAMA BARANG --}}
        <div>
            <label class="block text-sm font-medium">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ $inventaris->barang->nama_barang }}"
                   class="w-full border rounded px-3 py-2 mt-1">
            @error('nama_barang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- MERK TYPE --}}
        <div>
            <label class="block text-sm font-medium">Merk / Type</label>
            <input type="text" name="merk_type" value="{{ $inventaris->barang->merk_type }}"
                   class="w-full border rounded px-3 py-2 mt-1">
            @error('merk_type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- UKURAN --}}
        <div>
            <label class="block text-sm font-medium">Ukuran Konstruksi</label>
            <input type="text" name="ukuran_konstruksi" value="{{ $inventaris->barang->ukuran_konstruksi }}"
                   class="w-full border rounded px-3 py-2 mt-1">
            @error('ukuran_konstruksi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- SATUAN --}}
        <div>
            <label class="block text-sm font-medium">Satuan</label>
            <input type="text" name="satuan" value="{{ $inventaris->barang->satuan }}"
                   class="w-full border rounded px-3 py-2 mt-1">
            @error('satuan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- TAHUN PEMBELIAN --}}
        <div>
            <label class="block text-sm font-medium">Tahun Pembelian</label>
                <select name="tahun_pembelian" class="w-full border rounded px-3 py-2 mt-1">
                    @foreach($tahunList as $tahun)
                        <option value="{{ $tahun }}" {{ $inventaris->tahun_pembelian == $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
                @error('tahun_pembelian')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
        </div>

        {{-- KEADAAN --}}
        <div>
            <label class="block text-sm font-medium">Keadaan Barang</label>
                <select name="keadaan_barang" class="w-full border rounded px-3 py-2 mt-1">
                    <option value="B" {{ $inventaris->keadaan_barang=='B'?'selected':'' }}>Baik (B)</option>
                    <option value="KB" {{ $inventaris->keadaan_barang=='KB'?'selected':'' }}>Kurang Baik (KB)</option>
                    <option value="RB" {{ $inventaris->keadaan_barang=='RB'?'selected':'' }}>Rusak Berat (RB)</option>
                </select>
                @error('keadaan_barang')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
        </div>

        {{-- JUMLAH --}}
        <div>
            <label class="block text-sm font-medium">Jumlah Barang</label>
            <input type="number" name="jumlah_barang" value="{{ $inventaris->jumlah_barang }}"
                   class="w-full border rounded px-3 py-2 mt-1">
            @error('jumlah_barang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- HARGA --}}
        <div>
            <label class="block text-sm font-medium">Jumlah Harga</label>
            <input type="text"
                name="jumlah_harga"
                id="jumlah_harga"
                class="w-full border rounded px-3 py-2 mt-1"
                value="{{ number_format($inventaris->jumlah_harga, 0, ',', '.') }}"
                inputmode="numeric"
                autocomplete="off">

            @error('jumlah_harga')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- RUANGAN --}}
        <div class="col-span-2">
            <label class="block text-sm font-medium">Ruangan</label>
            <select name="ruangan_id" class="w-full border rounded px-3 py-2 mt-1">
                @foreach($ruangan as $r)
                    <option value="{{ $r->id }}" {{ $inventaris->ruangan_id == $r->id ? 'selected' : '' }}>
                        {{ $r->nama_ruangan }}
                    </option>
                @endforeach
            </select>
            @error('ruangan_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- KETERANGAN --}}
        <div class="col-span-2">
            <label class="block text-sm font-medium">Keterangan</label>
            <textarea name="keterangan" rows="3"
                      class="w-full border rounded px-3 py-2 mt-1">{{ $inventaris->keterangan }}</textarea>
            @error('keterangan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- BUTTON --}}
        <div class="col-span-2 flex justify-between pt-4 border-t">
            <a href="{{ route('inventaris.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded">Kembali</a>

            <button type="submit"
                    class="px-6 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600" style="cursor: pointer">
                Update Data
            </button>
        </div>
    </form>
</div>
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden'); // munculin kalau tadinya hidden
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection