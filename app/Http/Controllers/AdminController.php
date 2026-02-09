<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Feedback;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::with(['user', 'kategori'])->latest()->get();
        return view('admin.index', compact('pengaduans'));
    }

    public function show($id)
    {
        // Load feedbacks relationship
        $p = Pengaduan::with(['user', 'kategori', 'feedbacks'])->findOrFail($id);
        return response()->json($p);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['status' => 'required']);
        Pengaduan::findOrFail($id)->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diperbarui');
    }

    public function storeFeedback(Request $request)
    {
        $request->validate([
            'pengaduan_id' => 'required',
            'isi' => 'required'
        ]);

        Feedback::create([
            'pengaduan_id' => $request->pengaduan_id,
            'isi' => $request->isi,
            'tanggal' => Carbon::now()
        ]);

        // Auto update status ke Proses jika masih Menunggu
        $p = Pengaduan::find($request->pengaduan_id);
        if($p->status == 'Menunggu'){
            $p->update(['status' => 'Proses']);
        }

        // Return JSON jika request via AJAX (dari modal)
        if($request->ajax()){
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Tanggapan terkirim');
    }
}
