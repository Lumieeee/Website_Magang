<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lowongan;
use App\Models\Departemen;

class LowonganController extends Controller
{
    // Tampilkan semua data lowongan
    public function index()
    {
        $lowongan = Lowongan::with('departemen')->get();
        return view('lowongan.index', compact('lowongan'));
    }

    // Tampilkan form tambah
    public function create()
    {
        $departemen = Departemen::all();
        return view('lowongan.create', compact('departemen'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'dept_id' => 'required|exists:departemen,id',
            'posisi' => 'required',
            'quota' => 'required|integer',
            'deskripsi' => 'required',
        ]);
        Lowongan::create($request->all());
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambah');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $departemen = Departemen::all();
        return view('lowongan.edit', compact('lowongan', 'departemen'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'dept_id' => 'required|exists:departemen,id',
            'posisi' => 'required',
            'quota' => 'required|integer',
            'deskripsi' => 'required',
        ]);
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->update($request->all());
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->delete();
        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus');
    }
}



