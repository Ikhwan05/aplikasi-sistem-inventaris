<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function create() {
        $ruangan = Ruangan::all();

        return view('ruangan.create', compact('ruangan'));
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'nama_ruangan' => 'required|unique:ruangan,nama_ruangan'
        ]);

        Ruangan::create($validatedData);

        return back()->with('berhasil', 'Ruangan baru telah ditambahkan!');
    }

    public function destroy(string $id) {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->delete();

        return back()->with('berhasilHapus', 'Ruangan sudah terhapus!');
    }
}
