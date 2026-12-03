<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PkbmHelpers;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    use PkbmHelpers;

    public function edit()
    {
        $company = CompanyProfile::first() ?? new CompanyProfile();

        return view('admin.profil.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'tagline' => 'nullable|string|max:255',
            'sambutan' => 'nullable|string',
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'required|string',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:30',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], $this->messages());

        $company = CompanyProfile::first() ?? new CompanyProfile();

        $data['logo'] = $this->saveImage($request, 'logo', 'profil', $company->logo);
        $data['foto'] = $this->saveImage($request, 'foto', 'profil', $company->foto);

        $company->fill($data)->save();

        return redirect()->route('admin.profil.edit')->with('success', 'Profil lembaga berhasil disimpan.');
    }
}
