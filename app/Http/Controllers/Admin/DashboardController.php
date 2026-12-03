<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah = [
            'Artikel' => Article::count(),
            'Program' => Program::count(),
            'Galeri' => Gallery::count(),
            'User' => User::count(),
        ];

        $artikelTerbaru = Article::latest('tanggal')->latest('id')->take(5)->get();

        return view('admin.dashboard', compact('jumlah', 'artikelTerbaru'));
    }
}
