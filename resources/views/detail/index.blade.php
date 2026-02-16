@extends('layouts.app')

@section('title', 'Detail barang')

@push('styles')
        <style>
        @media print {
            body * { visibility: hidden; }
            #print-area, #print-area * { visibility: visible; }
            #print-area { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none; }
        }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-6 no-print">
        <h1 class="text-2xl font-bold text-gray-700">Detail Data Inventaris</h1>
        <div class="space-x-2">
            <a href="{{ route('inventaris.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded" style="cursor: pointer">Print Halaman Ini</button>
        </div>
    </div>

    <div id="print-area" class="bg-white shadow rounded-lg p-8">

        <h2 class="text-xl font-bold text-center mb-6 border-b pb-3">
            DATA INVENTARIS BARANG
        </h2>

        {{-- DATA INVENTARIS --}}
        <h3 class="font-semibold text-gray-700 mb-3">Informasi Inventaris</h3>
        <div class="grid grid-cols-2 gap-x-10 gap-y-3 text-sm mb-8">
            <div>Kode Barang</div><div>: {{ $inventaris->kode_barang }}</div>
            <div>Register</div><div>: {{ $inventaris->register }}</div>
            <div>Tahun Pembelian</div><div>: {{ $inventaris->tahun_pembelian }}</div>
            <div>Keadaan Barang</div><div>: {{ $inventaris->keadaan_barang }}</div>
            <div>Jumlah Barang</div><div>: {{ $inventaris->jumlah_barang }}</div>
            <div>Jumlah Harga</div><div>: Rp {{ number_format($inventaris->jumlah_harga,0,',','.') }}</div>
            <div>Ruangan</div><div>: {{ $inventaris->ruangan->nama_ruangan ?? '-' }}</div>
        </div>

        {{-- DATA MASTER BARANG --}}
        <h3 class="font-semibold text-gray-700 mb-3 border-t pt-4">Informasi Master Barang</h3>
        <div class="grid grid-cols-2 gap-x-10 gap-y-3 text-sm mb-8">
            <div>Nama Barang</div><div>: {{ $inventaris->barang->nama_barang ?? '-' }}</div>
            <div>Merk / Type</div><div>: {{ $inventaris->barang->merk_type ?? '-' }}</div>
            <div>Ukuran Konstruksi</div><div>: {{ $inventaris->barang->ukuran_konstruksi ?? '-' }}</div>
            <div>Satuan</div><div>: {{ $inventaris->barang->satuan ?? '-' }}</div>
        </div>

        <div class="mt-4">
            @if($inventaris->barang->foto)
                <img src="{{ asset('storage/'.$inventaris->barang->foto) }}"
                    class="w-54 rounded shadow mx-auto">
            @else
                <p class="text-gray-500 italic">Tidak ada foto</p>
            @endif
        </div>

        {{-- KETERANGAN --}}
        <div class="mt-4">
            <div class="font-semibold">Keterangan</div>
            <div class="border rounded p-3 mt-1 text-sm text-gray-700">
                {{ $inventaris->keterangan ?? '-' }}
            </div>
        </div>



        <div class="mt-10 text-right text-sm">
            Dicetak pada: {{ date('d M Y') }}
        </div>

    </div>
</div>

<script>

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
