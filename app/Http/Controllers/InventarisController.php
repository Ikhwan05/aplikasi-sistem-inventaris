<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Inventaris;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
{
    public function index() {
        $inventaris = Inventaris::with(['barang','ruangan'])
            ->when(request('search'), function($q){
                $q->whereHas('barang', function($qb){
                    $qb->where('nama_barang','like','%'.request('search').'%')
                    ->orWhere('kode_barang','like','%'.request('search').'%');
                });
            })
            ->when(request('tahun_dari'), fn($q)=>$q->where('tahun_pembelian','>=',request('tahun_dari')))
            ->when(request('tahun_sampai'), fn($q)=>$q->where('tahun_pembelian','<=',request('tahun_sampai')))
            ->paginate(10);

        
        $daftarTahun = Inventaris::select('tahun_pembelian')
                        ->whereNotNull('tahun_pembelian')
                        ->distinct()
                        ->orderBy('tahun_pembelian','asc')
                        ->pluck('tahun_pembelian');

        return view('home', compact('inventaris','daftarTahun'));
        
    }    

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();

        
        $tahunList = range(date('Y'), 1990);

        return view('create.create', compact('barang','ruangan','tahunList'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required',
            'register' => 'required|unique:inventaris,register',
            'nama_barang' => 'required',
            'tahun_pembelian' => 'nullable|digits:4',
            'jumlah_barang' => 'required|integer|min:1',
            'jumlah_harga' => 'nullable|numeric',
            'ruangan_id' => 'required|exists:ruangan,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'register.unique' => 'Register sudah digunakan, harus unik!',
            'ruangan_id.required' => 'Ruangan wajib dipilih!'
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        $harga = str_replace('.', '', $request->jumlah_harga);


        // 🔹 Simpan / Ambil Barang
        $barang = Barang::firstOrCreate(
            ['kode_barang' => $request->kode_barang],
            [
                'nama_barang' => $request->nama_barang,
                'merk_type' => $request->merk_type,
                'ukuran_konstruksi' => $request->ukuran_konstruksi,
                'satuan' => $request->satuan,
            ]
        );

        // kalau upload foto baru
            if ($fotoPath) {
                $barang->update(['foto' => $fotoPath]);
            }

        // 🔹 Simpan Inventaris
        Inventaris::create([
            'kode_barang' => $barang->kode_barang,
            'register' => $request->register,
            'tahun_pembelian' => $request->tahun_pembelian,
            'keadaan_barang' => $request->keadaan_barang,
            'jumlah_barang' => $harga,
            'jumlah_harga' => $request->jumlah_harga,
            'keterangan' => $request->keterangan,
            'ruangan_id' => $request->ruangan_id,
        ]);

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil ditambahkan!');
    }

    public function show($id)
    {
        $inventaris = Inventaris::with(['barang', 'ruangan'])->findOrFail($id);
        return view('detail.index', compact('inventaris'));
    }



    public function edit($id)
    {
        $inventaris = Inventaris::with('barang','ruangan')->findOrFail($id);
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        $tahunList = range(date('Y'), 1990);

        return view('edit.index', compact('inventaris','ruangan','tahunList'));
    }


        public function update(Request $request, $id)
    {
        $inventaris = Inventaris::with('barang')->findOrFail($id);

        $request->validate([
            'nama_barang' => 'required',
            'ruangan_id' => 'required|exists:ruangan,id',
        ]);

        if ($request->hasFile('foto')) {

            // hapus foto lama kalau ada
            if ($inventaris->barang->foto && Storage::disk('public')->exists($inventaris->barang->foto)) {
                Storage::disk('public')->delete($inventaris->barang->foto);
            }

            $inventaris->barang->foto = $request->file('foto')->store('barang', 'public');
        }

        // 🔹 UPDATE TABEL BARANG
        $inventaris->barang->update([
            'nama_barang' => $request->nama_barang,
            'merk_type' => $request->merk_type,
            'ukuran_konstruksi' => $request->ukuran_konstruksi,
            'satuan' => $request->satuan,
        ]);

        // 🔹 UPDATE TABEL INVENTARIS
        $inventaris->update([
            'tahun_pembelian' => $request->tahun_pembelian,
            'keadaan_barang' => $request->keadaan_barang,
            'jumlah_barang' => $request->jumlah_barang,
            'jumlah_harga' => $request->jumlah_harga,
            'keterangan' => $request->keterangan,
            'ruangan_id' => $request->ruangan_id,
        ]);

        return redirect()->route('inventaris.index')->with('successUpdate','Data berhasil diupdate');
    }



    public function destroy($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        // ambil barang berdasarkan relasi
        $barang = $inventaris->barang;

        // hapus inventaris dulu
        $inventaris->delete();

        // cek kalau barang itu sudah tidak dipakai inventaris lain
        if ($barang && $barang->inventaris()->count() == 0) {
            $barang->delete();
        }

        return back()->with('berhasilHapus', 'Data inventaris berhasil dihapus');
    }


    public function printPdf(Request $request)
    {
        $query = Inventaris::with('barang', 'ruangan');

        if ($request->search) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->tahun_dari) {
            $query->where('tahun_pembelian', '>=', $request->tahun_dari);
        }

        if ($request->tahun_sampai) {
            $query->where('tahun_pembelian', '<=', $request->tahun_sampai);
        }

        $inventaris = $query->orderBy('tahun_pembelian', 'desc')->get();

        $pdf = Pdf::loadView('inventaris.pdf', compact('inventaris'))
                ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-inventaris.pdf');
    }


}
