<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    // 1. TAMPILKAN DATA (READ)
    public function index()
    {
        $siswas = Siswa::latest()->paginate(5);
        return view('siswas.index', compact('siswas'));
    }

    // 2. TAMPILKAN FORM TAMBAH (CREATE)
    public function create()
    {
        return view('siswas.create');
    }

    // 3. SIMPAN DATA KE DATABASE (STORE)
    public function store(Request $request)
    {
        // Validasi
        $this->validate($request, [
            'image'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nis'       => 'required|min:3',
            'nama'      => 'required|min:3',
            'kelas'     => 'required'
        ]);

        // Upload Gambar
        $image = $request->file('image');
        $image->storeAs('public/siswas', $image->hashName());

        // Simpan
        Siswa::create([
            'foto'      => $image->hashName(), // Pastikan ini 'foto'
            'nis'       => $request->nis,
            'nama'      => $request->nama,
            'kelas'     => $request->kelas
        ]);

        return redirect()->route('siswas.index')->with(['success' => 'Data Siswa Berhasil Disimpan!']);
    }

    // 4. HAPUS DATA (DESTROY)
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // Hapus file gambar
        Storage::delete('public/siswas/'. $siswa->foto);

        // Hapus data di db
        $siswa->delete();

        return redirect()->route('siswas.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}