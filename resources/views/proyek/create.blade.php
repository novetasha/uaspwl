@extends('layouts.master')

@section('judul', 'Tambah Proyek')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Latar Belakang Halaman Berwarna */
    body {
        background-color: #eef2f5 !important; 
        color: #333 !important;
    }

    /* Perkecil padding halaman agar tidak perlu scroll */
    .page-wrapper {
        padding: 1.5rem 2rem; 
        min-height: 100vh;
        background-color: #eef2f5;
        background-image: radial-gradient(circle at top right, rgba(0, 168, 181, 0.15) 0%, transparent 50%);
    }

    .card-custom {
        background-color: #ffffff !important;
        border: none;
        border-radius: 15px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.08); 
    }

    .card-header-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
        border-radius: 15px 15px 0 0 !important;
        padding: 1rem 1.5rem; /* Header diperkecil */
    }

    .form-label {
        font-weight: 600;
        color: #555;
        font-size: 0.85rem;
        margin-bottom: 0.3rem; /* Jarak label ke input diperkecil */
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.5rem 0.75rem; /* Input diperkecil (tinggi) */
        font-size: 0.9rem; /* Font input diperkecil */
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #007b8a;
        box-shadow: 0 0 0 0.25rem rgba(0, 123, 138, 0.25);
    }

    .btn-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
        border: none;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-tosca:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 138, 0.3);
        color: white !important;
    }
</style>

<div class="page-wrapper">
    <div class="row justify-content-center">
        <div class="col-lg-7"> <!-- Diperkecil dari col-lg-8 agar lebih ramping -->
            <div class="card card-custom">
                <!-- Header Card Berwarna Tosca -->
                <div class="card-header card-header-tosca border-0 d-flex align-items-center">
                    <i class="fa-solid fa-folder-plus me-2 fs-5"></i>
                    <h5 class="mb-0 fw-bold">Form Tambah Proyek</h5>
                </div>
                
                <!-- Padding body card diperkecil dari p-5 menjadi p-4 -->
                <div class="card-body p-4"> 
                    <form action="{{ route('proyek.store') }}" method="POST">
                        @csrf
                        
                        <!-- Nama Proyek -->
                        <div class="mb-2"> <!-- mb-4 diganti mb-2 -->
                            <label class="form-label">Nama Proyek</label>
                            <input type="text" name="nama_proyek" class="form-control @error('nama_proyek') is-invalid @enderror" value="{{ old('nama_proyek') }}" placeholder="Contoh: Pembangunan Outlet Roti'O Cabang A" required>
                            @error('nama_proyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-2">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" placeholder="Contoh: Jl. Sudirman, Kediri" required>
                            @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tanggal -->
                        <div class="row mb-2">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai') }}" required>
                                @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estimasi Selesai</label>
                                <input type="date" name="tanggal_estimasi_selesai" class="form-control @error('tanggal_estimasi_selesai') is-invalid @enderror" value="{{ old('tanggal_estimasi_selesai') }}" required>
                                @error('tanggal_estimasi_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Nilai Kontrak -->
                        <div class="mb-2">
                            <label class="form-label">Nilai Kontrak (Rp)</label>
                            <input type="number" name="nilai_kontrak" class="form-control @error('nilai_kontrak') is-invalid @enderror" value="{{ old('nilai_kontrak') }}" placeholder="Contoh: 150000000" required>
                            @error('nilai_kontrak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Pilih PIC -->
                        <div class="mb-3">
                            <label class="form-label">Pilih PIC (Penanggung Jawab)</label>
                            <select name="pic_id" class="form-select @error('pic_id') is-invalid @enderror" required>
                                <option value="">-- Pilih PIC --</option>
                                @foreach($pics as $pic)
                                    <option value="{{ $pic->id }}" {{ old('pic_id') == $pic->id ? 'selected' : '' }}>
                                        {{ $pic->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pic_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <a href="{{ route('proyek.index') }}" class="btn btn-light shadow-sm fw-bold px-4" style="border-radius: 8px;">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-tosca px-4">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Proyek
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection