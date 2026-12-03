<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PkbmHelpers;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    use PkbmHelpers;

    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:200',
            'kategori' => ['required', Rule::in(Article::KATEGORI)],
            'tanggal' => 'required|date',
            'status' => ['required', Rule::in(['terbit', 'draft'])],
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $articles = Article::query()
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%' . $request->q . '%'))
            ->latest('tanggal')->latest('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.form', [
            'article' => new Article(['status' => 'terbit', 'kategori' => 'Kegiatan', 'tanggal' => now()]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['gambar'] = $this->saveImage($request, 'gambar', 'articles');

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['gambar'] = $this->saveImage($request, 'gambar', 'articles', $article->gambar);

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Article $article)
    {
        $this->deleteImage($article->gambar);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    // Report PDF (DomPDF)
    public function pdf()
    {
        $articles = Article::latest('tanggal')->latest('id')->get();

        $pdf = Pdf::loadView('admin.articles.pdf', [
            'articles' => $articles,
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-artikel.pdf');
    }
}
