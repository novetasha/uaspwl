<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyek;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // JIKA YANG LOGIN ADALAH PIC, LANGSUNG ARAHKAN KE HALAMAN PROYEK SAYA
        if ($user->role == 'pic') {
            return redirect()->route('pic.proyek');
        }

        // Login Admin atau Owner
        $totalProyek = Proyek::count();
        $proyekBaru = Proyek::where('status', 'Baru')->count();
        $proyekBerjalan = Proyek::where('status', 'Berjalan')->count();
        $proyekSelesai = Proyek::where('status', 'Selesai')->count();
        $proyekTerbaru = Proyek::latest()->take(5)->get();

        // Owner, hitung total nilai kontrak
        $totalNilaiKontrak = 0;
        if ($user->role == 'owner') {
            $totalNilaiKontrak = Proyek::sum('nilai_kontrak');
        }

        return view('dashboard.index', compact(
            'totalProyek', 
            'proyekBaru', 
            'proyekBerjalan', 
            'proyekSelesai', 
            'proyekTerbaru', 
            'totalNilaiKontrak'
        ));
    }
}