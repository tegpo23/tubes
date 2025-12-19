<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::latest()->paginate(5);
        return view('gurus.index', compact('gurus'));
    }

    public function create()
    {
        return view('gurus.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'foto'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nip'       => 'required|min:5',
            'nama'      => 'required|min:5',
            'mapel'     => 'required'
        ]);

        $image = $request->file('foto');
        $image->storeAs('public/gurus', $image->hashName());

        Guru::create([
            'foto'      => $image->hashName(),
            'nip'       => $request->nip,
            'nama'      => $request->nama,
            'mapel'     => $request->mapel
        ]);

        return redirect()->route('gurus.index')->with(['success' => 'Data Guru Berhasil Disimpan!']);
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        Storage::delete('public/gurus/'. $guru->foto);
        $guru->delete();
        return redirect()->route('gurus.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}