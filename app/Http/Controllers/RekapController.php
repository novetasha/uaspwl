<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyek;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $proyek = Proyek::whereMonth('tanggal_mulai', $bulan)
                        ->whereYear('tanggal_mulai', $tahun)
                        ->get();

        $totalNilaiKontrak = $proyek->sum('nilai_kontrak');

        return view('rekap.index', compact('proyek', 'bulan', 'tahun', 'totalNilaiKontrak'));
    }
}