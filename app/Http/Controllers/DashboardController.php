<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Pengurus;
use App\Models\Article; // <-- Import Model Artikel

class DashboardController extends Controller
{
    public function index() {
        // Data Statistik
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalArtikel = Article::count();

        // Data untuk ditampilkan di list
        $guruTerbaru = Guru::latest()->take(5)->get(); // 5 Guru terbaru
        $artikelTerbaru = Article::latest()->take(3)->get(); // 3 Berita terbaru
        $pengurusInti = Pengurus::all();

        return view('dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalArtikel', 
            'guruTerbaru', 'artikelTerbaru', 'pengurusInti'
        ));
    }
}