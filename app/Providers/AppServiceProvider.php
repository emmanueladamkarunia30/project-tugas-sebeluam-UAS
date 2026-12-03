<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data profil lembaga dibagikan ke semua view (dibaca saat view dirender,
        // jadi aman dijalankan sebelum tabel dibuat oleh migration).
        $profil = null;

        View::composer(['layouts.*', 'partials.*', 'page.*', 'auth.*', 'admin.*'], function ($view) use (&$profil) {
            $profil ??= CompanyProfile::first() ?? new CompanyProfile([
                'nama' => 'PKBM Global Lentera Kasih',
                'alamat' => '',
                'email' => '',
            ]);

            $view->with('profil', $profil);
        });
    }
}
