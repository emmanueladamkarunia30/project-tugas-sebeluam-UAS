<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Program;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $programs = Program::orderBy('id')->take(3)->get();
        $berita = Article::terbit()->latest('tanggal')->latest('id')->take(3)->get();

        return view('page.home', compact('programs', 'berita'));
    }

    public function profil()
    {
        return view('page.profil');
    }

    public function program()
    {
        return view('page.program', ['programs' => Program::orderBy('id')->get()]);
    }

    public function berita()
    {
        $articles = Article::terbit()->latest('tanggal')->latest('id')->paginate(4);

        return view('page.berita', compact('articles'));
    }

    public function beritaShow(Article $article)
    {
        abort_if($article->status !== 'terbit', 404);

        $lain = Article::terbit()->where('id', '!=', $article->id)->latest('tanggal')->take(3)->get();

        return view('page.berita-detail', compact('article', 'lain'));
    }

    public function galeri(Request $request)
    {
        $kategori = Gallery::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        $query = Gallery::query();
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $galleries = $query->latest('id')->get();

        return view('page.galeri', compact('galleries', 'kategori'));
    }
}
