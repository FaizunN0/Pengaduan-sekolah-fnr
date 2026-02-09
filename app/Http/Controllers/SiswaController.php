<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SiswaController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        $riwayats = Pengaduan::where('user_id', Auth::id())
                    ->with(['kategori', 'feedbacks'])
                    ->latest()
                    ->get();

        return view('siswa.index', compact('kategoris', 'riwayats'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input (Diperbarui)
        $request->validate([
            'kategori_id' => 'required|numeric',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'required|string',
            // Perubahan: Hapus 'mimes', cukup 'image'. Max size naik jadi 5MB
            'foto' => 'nullable|image|max:5120'
        ], [
            // Custom Error Message agar lebih jelas
            'foto.image' => 'File harus berupa gambar (JPG, PNG, GIF, WEBP, dll).',
            'foto.max' => 'Ukuran foto maksimal 5MB.'
        ]);

        try {
            // 2. Upload Foto
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('pengaduan', 'public');
            }

            // 3. Simpan Data
            Pengaduan::create([
                'user_id' => Auth::id(),
                'kategori_id' => $request->kategori_id,
                'tanggal' => Carbon::now(),
                'lokasi' => $request->lokasi,
                'keterangan' => $request->keterangan,
                'foto' => $path ?? null,
                'status' => 'Menunggu'
            ]);

            return redirect()->back()->with('success', 'Aspirasi berhasil dikirim!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $p = Pengaduan::where('user_id', Auth::id())
                ->with(['kategori', 'feedbacks'])
                ->findOrFail($id);
        return response()->json($p);
    }
}
