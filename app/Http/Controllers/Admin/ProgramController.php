<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PkbmHelpers;
use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    use PkbmHelpers;

    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:150',
            'kategori' => ['required', Rule::in(Program::KATEGORI)],
            'deskripsi' => 'nullable|string',
            'durasi' => 'nullable|string|max:100',
            'biaya' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $programs = Program::orderBy('id')->paginate(5);

        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.form', ['program' => new Program()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['gambar'] = $this->saveImage($request, 'gambar', 'programs');

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['gambar'] = $this->saveImage($request, 'gambar', 'programs', $program->gambar);

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diubah.');
    }

    public function destroy(Program $program)
    {
        $this->deleteImage($program->gambar);
        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }
}
