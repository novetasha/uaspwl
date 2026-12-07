@extends('layouts.master')

@section('judul', 'Edit Proyek')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        background-color: #eef2f5 !important; 
        color: #333 !important;
    }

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
        padding: 1rem 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #555;
        font-size: 0.85rem;
        margin-bottom: 0.3rem;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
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
        <div class="col-lg-7">
            <div class="card card-custom">
                <!-- Header Card Berwarna Tosca -->
                <div class="card-header card-header-tosca border-0 d-flex align-items-center">
                    <i class="fa-solid fa-pen-to-square me-2 fs-5"></i>
                    <h5 class="mb-0 fw-bold">Form Edit Proyek</h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('proyek.update', $proyek->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Nama Proyek -->
                        <div class="mb-2">
                            <label class="form-label">Nama Proyek</label>
                            <input type="text" name="nama_proyek" class="form-control @error('nama_proyek') is-invalid @enderror" value="{{ old('nama_proyek', $proyek->nama_proyek) }}" required>
                            @error('nama_proyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-2">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $proyek->lokasi) }}" required>
                            @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tanggal -->
                        <div class="row mb-2">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($proyek->tanggal_mulai)->format('Y-m-d')) }}" required>
                                @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Estimasi Selesai</label>
                                <input type="date" name="tanggal_estimasi_selesai" class="form-control @error('tanggal_estimasi_selesai') is-invalid @enderror" value="{{ old('tanggal_estimasi_selesai', \Carbon\Carbon::parse($proyek->tanggal_estimasi_selesai)->format('Y-m-d')) }}" required>
                                @error('tanggal_estimasi_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Nilai Kontrak -->
                        <div class="mb-2">
                            <label class="form-label">Nilai Kontrak (Rp)</label>
                            <input type="number" name="nilai_kontrak" class="form-control @error('nilai_kontrak') is-invalid @enderror" value="{{ old('nilai_kontrak', $proyek->nilai_kontrak) }}" required>
                            @error('nilai_kontrak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Pilih PIC -->
                        <div class="mb-2">
                            <label class="form-label">Pilih PIC (Penanggung Jawab)</label>
                            <select name="pic_id" class="form-select @error('pic_id') is-invalid @enderror" required>
                                <option value="">-- Pilih PIC --</option>
                                @foreach($pics as $pic)
                                    <option value="{{ $pic->id }}" {{ old('pic_id', $proyek->pic_id) == $pic->id ? 'selected' : '' }}>
                                        {{ $pic->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pic_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Status Proyek -->
                        <div class="mb-3">
                            <label class="form-label">Status Proyek</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Baru" {{ $proyek->status == 'Baru' ? 'selected' : '' }}>Baru</option>
                                <option value="Berjalan" {{ $proyek->status == 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                                <option value="Selesai" {{ $proyek->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <a href="{{ route('proyek.index') }}" class="btn btn-light shadow-sm fw-bold px-4" style="border-radius: 8px;">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-tosca px-4">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection