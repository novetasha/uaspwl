<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pekerjaan;
use App\Models\Proyek;

class PekerjaanController extends Controller
{
    // Menambah pekerjaan baru
    public function store(Request $request)
    {
        $request->validate([
            'proyek_id' => 'required|exists:proyek,id',
            'nama_pekerjaan' => 'required|string|max:255',
        ]);

        Pekerjaan::create([
            'proyek_id' => $request->proyek_id,
            'nama_pekerjaan' => $request->nama_pekerjaan,
            'is_selesai' => false,
        ]);

        return back()->with('success', 'Pekerjaan berhasil ditambahkan.');
    }

    // Mencentang / membatalkan centang
    public function toggle($id)
    {
        $pekerjaan = Pekerjaan::findOrFail($id);
        $pekerjaan->is_selesai = !$pekerjaan->is_selesai;
        $pekerjaan->save();

        // Hitung ulang progress proyek
        $proyek = Proyek::with('pekerjaan')->findOrFail($pekerjaan->proyek_id);
        $totalPekerjaan = $proyek->pekerjaan->count();
        
        if ($totalPekerjaan > 0) {
            $selesai = $proyek->pekerjaan->where('is_selesai', true)->count();
            $progress = ($selesai / $totalPekerjaan) * 100;
            $proyek->progress = round($progress); // Bulatkan ke atas/bawah
            $proyek->save();
        }

        return back()->with('success', 'Progress proyek diperbarui.');
    }
}