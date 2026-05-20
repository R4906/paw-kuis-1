<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController 
{
    public function index()
    {
        $prodis = Prodi::latest()->paginate(10);
        return view('prodi.index', compact('prodis'));
    }

    public function create()
    {
        return view('prodi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_prodi'   => 'required|string|max:255',
            'nama_kaprodi' => 'required|string|max:255',
            'alias_prodi'  => 'required|string|max:10',
        ], [
            'nama_prodi.required'   => 'Nama Prodi wajib diisi.',
            'nama_kaprodi.required' => 'Nama Kaprodi wajib diisi.',
            'alias_prodi.required'  => 'Alias Prodi wajib diisi.',
            'alias_prodi.max'       => 'Alias Prodi maksimal 10 karakter.',
        ]);

        try {
            Prodi::create($validated);
            return redirect()->route('prodi.index')
                ->with('success', 'Data Prodi berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data. Silakan coba lagi.')
                ->withInput();
        }
    }

    public function show(Prodi $prodi)
    {
        return view('prodi.show', compact('prodi'));
    }

    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $validated = $request->validate([
            'nama_prodi'   => 'required|string|max:255',
            'nama_kaprodi' => 'required|string|max:255',
            'alias_prodi'  => 'required|string|max:10',
        ], [
            'nama_prodi.required'   => 'Nama Prodi wajib diisi.',
            'nama_kaprodi.required' => 'Nama Kaprodi wajib diisi.',
            'alias_prodi.required'  => 'Alias Prodi wajib diisi.',
            'alias_prodi.max'       => 'Alias Prodi maksimal 10 karakter.',
        ]);

        try {
            $prodi->update($validated);
            return redirect()->route('prodi.index')
                ->with('success', 'Data Prodi berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data. Silakan coba lagi.')
                ->withInput();
        }
    }

    public function destroy(Prodi $prodi)
    {
        try {
            $prodi->delete();
            return redirect()->route('prodi.index')
                ->with('success', 'Data Prodi berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data.');
        }
    }
}