<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Tampilan Publik (Daftar Artikel untuk Pengunjung)
    public function index()
    {
        $articles = Article::latest()->get();
        return view('welcome', compact('articles'));
    }

    // Tampilan Admin (Dashboard untuk CRUD)
    public function dashboard()
    {
        $articles = Article::latest()->get();
        return view('dashboard', compact('articles'));
    }

    // Form Tambah Artikel
    public function create()
    {
        return view('articles.create');
    }

    // Simpan Artikel (Store)
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'penulis' => 'required',
            'tanggal_publikasi' => 'required|date'
        ]);

        Article::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Artikel berhasil ditambahkan');
    }

    // Form Edit
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    // Update Artikel
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'penulis' => 'required',
        ]);

        $article->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Artikel berhasil diupdate');
    }

    // Hapus Artikel
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('dashboard')->with('success', 'Artikel dihapus');
    }
}
