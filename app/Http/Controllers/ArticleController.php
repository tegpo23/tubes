<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(5);
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'gambar'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'judul'     => 'required|min:5',
            'konten'    => 'required|min:10'
        ]);

        $image = $request->file('gambar');
        $image->storeAs('public/articles', $image->hashName());

        Article::create([
            'gambar'    => $image->hashName(),
            'judul'     => $request->judul,
            'konten'    => $request->konten,
            'penulis'   => 'Admin' // Default penulis
        ]);

        return redirect()->route('articles.index')->with(['success' => 'Artikel Berhasil Terbit!']);
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        Storage::delete('public/articles/'. $article->gambar);
        $article->delete();
        return redirect()->route('articles.index')->with(['success' => 'Artikel Dihapus!']);
    }
}