<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use App\Models\Lowongan;

class ApprovalController extends Controller
{
    // Tampilkan daftar pendaftar magang untuk admin
    public function index()
    {
        $pendaftar = Pendaftar::with('lowongan')->orderByDesc('created_at')->get();
        return view('pendaftaran.index', compact('pendaftar'));
    }

    // Approve pendaftar
    public function accept($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->status = 'A';
        $pendaftar->save();
        return redirect()->back()->with('success', 'Pendaftar berhasil di-approve');
    }

    // Reject pendaftar
    public function reject($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->status = 'R';
        $pendaftar->save();
        return redirect()->back()->with('success', 'Pendaftar berhasil di-reject');
    }
}
