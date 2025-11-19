<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Lowongan;
use App\Models\Pendaftar;

class PendaftaranController extends Controller
{
    public function create()
    {
        $lowongan = Lowongan::with('departemen')->get();
        return view('pendaftaran.create', compact('lowongan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_lowongan' => 'required|exists:lowongan,id',
            'name' => 'required',
            'gender' => 'required|in:male,female',
            'dob' => 'required|date',
            'address' => 'required',
            'no_telp' => 'required',
            'university' => 'required',
            'major' => 'required',
            'ipk' => 'required|numeric',
            'path_cv' => 'required|file|mimes:pdf,doc,docx',
        ]);

        $cvPath = $request->file('path_cv')->store('cv', 'public');

        Pendaftar::create([
            'id_lowongan' => $request->id_lowongan,
            'name' => $request->name,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'address' => $request->address,
            'no_telp' => $request->no_telp,
            'university' => $request->university,
            'major' => $request->major,
            'ipk' => $request->ipk,
            'path_cv' => $cvPath,
            'status' => 'P',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil dikirim');
    }
}
