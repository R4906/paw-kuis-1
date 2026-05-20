<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController
{
    public function index()
    {
        $fakultas = Fakultas::latest()->paginate(10);
        return view('fakultas.index', compact('fakultas'));
    }

    public function create()
    {
        return view('fakultas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_fakultas' => 'required|string|max:255',
            'nama_dekan'    => 'required|string|max:255',
        ], [
            'nama_fakultas.required' => 'Nama Fakultas wajib diisi.',
            'nama_dekan.required'    => 'Nama Dekan wajib diisi.',
        ]);

        try {
            Fakultas::create($validated);
            return redirect()->route('fakultas.index')
                ->with('success', 'Data Fakultas berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data. Silakan coba lagi.')
                ->withInput();
        }
    }

    public function show(Fakultas $fakultas)
    {
        return view('fakultas.show', compact('fakultas'));
    }

    public function edit(Fakultas $fakultas)
    {
        return view('fakultas.edit', compact('fakultas'));
    }

    public function update(Request $request, Fakultas $fakultas)
    {
        $validated = $request->validate([
            'nama_fakultas' => 'required|string|max:255',
            'nama_dekan'    => 'required|string|max:255',
        ], [
            'nama_fakultas.required' => 'Nama Fakultas wajib diisi.',
            'nama_dekan.required'    => 'Nama Dekan wajib diisi.',
        ]);

        try {
            $fakultas->update($validated);
            return redirect()->route('fakultas.index')
                ->with('success', 'Data Fakultas berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data. Silakan coba lagi.')
                ->withInput();
        }
    }

    public function destroy(Fakultas $fakultas)
    {
        try {
            $fakultas->delete();
            return redirect()->route('fakultas.index')
                ->with('success', 'Data Fakultas berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data.');
        }
    }
}
