<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #f2f2f2; text-align: center; }
        h2 { text-align: center; margin-bottom: 0; }
        .tanggal { text-align: right; font-size: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>LAPORAN DATA INVENTARIS BARANG</h2>
    <div class="tanggal">
        Dicetak pada: {{ date('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Register</th>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Merk / Type</th>
                <th>Ukuran</th>
                <th>Satuan</th>
                <th>Tahun Beli</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Ruangan</th>
                <th>Harga Total</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventaris as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                    <td>{{ $item->register }}</td>
                    <td>
                        @if($item->barang->foto)
                            <img src="{{ public_path('storage/'.$item->barang->foto) }}" width="60">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $item->barang->merk_type ?? '-' }}</td>
                    <td>{{ $item->barang->ukuran_konstruksi ?? '-' }}</td>
                    <td>{{ $item->barang->satuan ?? '-' }}</td>
                    <td>{{ $item->tahun_pembelian ?? '-' }}</td>
                    <td>{{ $item->jumlah_barang }}</td>
                    <td>{{ $item->keadaan_barang }}</td>
                    <td>{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
                    <td>Rp {{ number_format($item->jumlah_harga, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
