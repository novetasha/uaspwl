<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyek;
use App\Models\User;
use App\Models\Pekerjaan;
use Illuminate\Support\Facades\Auth;

class ProyekController extends Controller
{
    public function index()
    {
        $proyek = Proyek::with('pic')->latest()->get();
        return view('proyek.index', compact('proyek'));
    }

    // Menampilkan form tambah proyek
    public function create()
    {
        $pics = User::where('role', 'pic')->get();
        return view('proyek.create', compact('pics'));
    }

    // Menyimpan proyek baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'nilai_kontrak' => 'required|numeric',
            'tanggal_mulai' => 'required|date',
            'tanggal_estimasi_selesai' => 'required|date|after_or_equal:today|after:tanggal_mulai',
            'pic_id' => 'required|exists:users,id',
        ], [
            'nama_proyek.required' => 'Nama Proyek wajib diisi.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'nilai_kontrak.required' => 'Nilai Kontrak wajib diisi.',
            'nilai_kontrak.numeric' => 'Nilai Kontrak harus berupa angka.',
            'tanggal_mulai.required' => 'Tanggal Mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal Mulai tidak valid.',
            'tanggal_estimasi_selesai.required' => 'Estimasi Selesai wajib diisi.',
            'tanggal_estimasi_selesai.date' => 'Estimasi Selesai tidak valid.',
            'tanggal_estimasi_selesai.after_or_equal' => 'Estimasi Selesai tidak boleh tanggal yang sudah lewat.',
            'tanggal_estimasi_selesai.after' => 'Estimasi Selesai harus setelah Tanggal Mulai.',
            'pic_id.required' => 'PIC wajib dipilih.',
            'pic_id.exists' => 'PIC yang dipilih tidak valid.',
        ]);

        $proyek = Proyek::create([
            'nama_proyek' => $request->nama_proyek,
            'lokasi' => $request->lokasi,
            'nilai_kontrak' => $request->nilai_kontrak,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_estimasi_selesai' => $request->tanggal_estimasi_selesai,
            'status' => 'Baru',
            'progress' => 0,
            'pic_id' => $request->pic_id,
        ]);

        $pekerjaanStandar = [
            'Pekerjaan Persiapan & Sipil',
            'Pekerjaan Struktur & Arsitektur',
            'Pekerjaan Electrical & Plumbing',
            'Pekerjaan Furniture & Interior',
            'Finishing'
        ];

        foreach ($pekerjaanStandar as $nama) {
            Pekerjaan::create([
                'proyek_id' => $proyek->id,
                'nama_pekerjaan' => $nama,
                'is_selesai' => false,
            ]);
        }

        return redirect()->route('proyek.index')->with('success', 'Proyek dan daftar pekerjaan berhasil ditambahkan.');
    }

    // Menampilkan detail proyek (Admin)
    public function show($id)
    {
        $proyek = Proyek::with('pekerjaan')->findOrFail($id);
        return view('proyek.show', compact('proyek'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $proyek = Proyek::findOrFail($id);
        $pics = User::where('role', 'pic')->get();
        return view('proyek.edit', compact('proyek', 'pics'));
    }

    // Menyimpan perubahan proyek
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'nilai_kontrak' => 'required|numeric',
            'tanggal_mulai' => 'required|date',
            'tanggal_estimasi_selesai' => 'required|date|after_or_equal:today|after:tanggal_mulai',
            'pic_id' => 'required|exists:users,id',
            'status' => 'required|in:Baru,Berjalan,Selesai',
        ], [
            'nama_proyek.required' => 'Nama Proyek wajib diisi.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'nilai_kontrak.required' => 'Nilai Kontrak wajib diisi.',
            'nilai_kontrak.numeric' => 'Nilai Kontrak harus berupa angka.',
            'tanggal_mulai.required' => 'Tanggal Mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal Mulai tidak valid.',
            'tanggal_estimasi_selesai.required' => 'Estimasi Selesai wajib diisi.',
            'tanggal_estimasi_selesai.date' => 'Estimasi Selesai tidak valid.',
            'tanggal_estimasi_selesai.after_or_equal' => 'Estimasi Selesai tidak boleh tanggal yang sudah lewat.',
            'tanggal_estimasi_selesai.after' => 'Estimasi Selesai harus setelah Tanggal Mulai.',
            'pic_id.required' => 'PIC wajib dipilih.',
            'pic_id.exists' => 'PIC yang dipilih tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Baru, Berjalan, atau Selesai.',
        ]);

        $proyek = Proyek::findOrFail($id);
        $proyek->update($request->all());

        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $proyek = Proyek::findOrFail($id);
        $proyek->delete();

        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil dihapus.');
    }

    // FUNGSI KHUSUS UNTUK PIC

    // Menampilkan daftar proyek untuk PIC yang login
    public function indexPic(Request $request)
    {
        $query = Proyek::where('pic_id', Auth::id());

        // Fitur Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama_proyek', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%');
            });
        }

        // Fitur Filter Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $proyek = $query->latest()->get();
        return view('proyek.index_pic', compact('proyek'));
    }

    // Menampilkan detail proyek untuk PIC
    public function showPic($id)
    {
        $proyek = Proyek::with('pekerjaan')->findOrFail($id);
        
        if ($proyek->pic_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke proyek ini.');
        }

        return view('proyek.show_pic', compact('proyek'));
    }
}