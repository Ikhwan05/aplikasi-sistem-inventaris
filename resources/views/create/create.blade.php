@extends('layouts.app')


@section('title', 'Tambah Data')

@section('content')
<div class="bg-white shadow-lg rounded-lg w-full max-w-3xl p-8 mx-auto">
    <h1 class="text-2xl font-bold mb-6 border-b pb-2">Tambah Data Inventaris</h1>

    <form action="{{ route('inventaris.store') }}" method="POST" class="grid grid-cols-2 gap-5" enctype="multipart/form-data">
        @csrf

        @php
            $inputClass = "w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500";
        @endphp

        @if ($errors->any())
            <div class="col-span-2 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- KODE BARANG --}}
        <div>
            <label class="block text-sm font-medium">Kode Barang</label>
            <input type="text" name="kode_barang" required class="{{ $inputClass }}" value="{{ old('kode_barang') }}">
            @error('kode_barang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- REGISTER --}}
        <div>
            <label class="block text-sm font-medium">Register (Unik)</label>
            <input type="text" name="register" required class="{{ $inputClass }}" value="{{ old('register') }}">
            @error('register')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>



        <div>
            <label class="block text-sm font-medium">Foto Barang</label>
            <input type="file" name="foto" accept="image/*"
                onchange="previewImage(event)"
                class="w-full border rounded px-3 py-2 mt-1">

            <img id="preview" class="mt-3 w-40 rounded shadow hidden"/>
            @error('foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- NAMA BARANG --}}
        <div>
            <label class="block text-sm font-medium">Nama / Jenis Barang</label>
            <input type="text" name="nama_barang" required class="{{ $inputClass }}" value="{{ old('nama_barang') }}">
            @error('nama_barang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- MERK / TYPE --}}
        <div>
            <label class="block text-sm font-medium">Merk / Type</label>
            <input type="text" name="merk_type" class="{{ $inputClass }}" value="{{ old('merk_type') }}">
            @error('merk_type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- TAHUN PEMBELIAN --}}
        <div>
            <label class="block text-sm font-medium">Tahun Pembelian</label>
                <select name="tahun_pembelian" class="{{ $inputClass }}">
                    <option value="">-- Pilih Tahun --</option>
                    @foreach($tahunList as $tahun)
                        <option value="{{ $tahun }}" {{ old('tahun_pembelian') == $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
                @error('tahun_pembelian')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
        </div>


        {{-- UKURAN KONSTRUKSI --}}
        <div>
            <label class="block text-sm font-medium">Ukuran Konstruksi</label>
            <input type="text" name="ukuran_konstruksi" class="{{ $inputClass }}" value="{{ old('ukuran_konstruksi') }}">
            @error('ukuran_konstruksi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        {{-- SATUAN --}}
        <div>
            <label class="block text-sm font-medium">Satuan</label>
            <input type="text" name="satuan" class="{{ $inputClass }}" value="{{ old('satuan') }}">
            @error('satuan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- KEADAAN BARANG --}}
        <div>
            <label class="block text-sm font-medium">Keadaan Barang</label>
                <select name="keadaan_barang" class="{{ $inputClass }}">
                    <option value="">-- Pilih --</option>
                    <option value="B" {{ old('keadaan_barang') == 'B' ? 'selected' : '' }}>Baik (B)</option>
                    <option value="KB" {{ old('keadaan_barang') == 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                    <option value="RB" {{ old('keadaan_barang') == 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
                </select>
                @error('keadaan_barang')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
        </div>

        {{-- JUMLAH BARANG --}}
        <div>
            <label class="block text-sm font-medium">Jumlah Barang</label>
            <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang', 1) }}" min="1" class="{{ $inputClass }}">
            @error('jumlah_barang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- JUMLAH HARGA --}}
        <div>
            <label class="block text-sm font-medium">Jumlah Harga</label>
            <input type="text" name="jumlah_harga" value="{{ old('jumlah_harga') }}" class="{{ $inputClass }}" id="jumlah_harga" autocomplete="off" inputmode="numeric">
            @error('jumlah_harga')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- RUANGAN --}}
        <div class="col-span-2">
            <label class="block text-sm font-medium">Ruangan</label>
            <select name="ruangan_id" class="{{ $inputClass }}">
                <option value="">-- Pilih Ruangan --</option>
                @foreach($ruangan as $r)
                    <option value="{{ $r->id }}" {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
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
            <textarea name="keterangan" rows="3" class="{{ $inputClass }}">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="col-span-2 flex justify-between pt-4 border-t">
            <a href="{{ route('inventaris.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>

            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" style="cursor: pointer">
                Simpan Inventaris
            </button>
        </div>
    </form>
</div>

<script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const img = document.getElementById('preview');
                img.src = reader.result;
                img.classList.remove('hidden');
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        const input = document.getElementById('jumlah_harga');

        input.addEventListener('input', function(e) {
            let angka = this.value.replace(/\D/g, '');

            if (angka === '') {
                this.value = '';
                return;
            }

            this.value = new Intl.NumberFormat('id-ID').format(angka);
        });

</script>



@endsection
