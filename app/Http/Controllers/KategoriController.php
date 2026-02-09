<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|max:45']);
        Kategori::create(['nama' => $request->nama]);
        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function destroy($id)
    {
        try {
            $kategori = Kategori::findOrFail($id);
            $kategori->delete();
            return back()->with('success', 'Kategori berhasil dihapus');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Gagal hapus! Kategori sedang digunakan dalam data pengaduan.');
        }
    }
}
