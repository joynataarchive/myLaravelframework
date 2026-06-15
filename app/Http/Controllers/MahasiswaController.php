<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->get();
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'           => 'required|string|max:20|unique:mahasiswas,nim',
            'nama'          => 'required|string|max:100',
            'prodi'         => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        $mahasiswa = Mahasiswa::create([
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'prodi'         => $request->prodi,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        if ($mahasiswa) {
            return redirect()
                ->route('mahasiswa.index')
                ->with(['success' => 'Data mahasiswa berhasil ditambahkan']);
        } else {
            return redirect()
                ->back()
                ->withInput()
                ->with(['error' => 'Terjadi kesalahan, silakan coba lagi']);
        }
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim'           => 'required|string|max:20|unique:mahasiswas,nim,' . $id,
            'nama'          => 'required|string|max:100',
            'prodi'         => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'prodi'         => $request->prodi,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        if ($mahasiswa) {
            return redirect()
                ->route('mahasiswa.index')
                ->with(['success' => 'Data mahasiswa berhasil diperbarui']);
        } else {
            return redirect()
                ->back()
                ->withInput()
                ->with(['error' => 'Terjadi kesalahan, silakan coba lagi']);
        }
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        if ($mahasiswa) {
            return redirect()
                ->route('mahasiswa.index')
                ->with(['success' => 'Data mahasiswa berhasil dihapus']);
        } else {
            return redirect()
                ->route('mahasiswa.index')
                ->with(['error' => 'Terjadi kesalahan, silakan coba lagi']);
        }
    }
}
