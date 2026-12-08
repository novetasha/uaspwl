@extends('layouts.master')

@section('judul', 'Detail Proyek')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        background-color: #eef2f5 !important; 
        color: #333 !important;
    }

    .page-wrapper {
        padding: 2rem;
        min-height: 100vh;
    }

    .card-custom {
        background-color: #ffffff !important;
        border: none;
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
    }

    /* Header Card Menggunakan Warna Tosca */
    .card-header-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
        border-radius: 15px 15px 0 0 !important;
        padding: 1rem 1.5rem;
    }

    .info-list { list-style: none; padding: 0; margin: 0; }
    .info-list li {
        padding: 12px 0; border-bottom: 1px dashed #eaecf0;
        display: flex; justify-content: space-between; align-items: center;
    }
    .info-list li:last-child { border-bottom: none; }
    .info-label { color: #8898aa; font-weight: 600; font-size: 0.9rem; }
    .info-value { color: #1a252f; font-weight: 700; text-align: right; }
    
    .task-item {
        display: flex; align-items: center; padding: 15px;
        border: 1px solid #eaecf0; border-radius: 10px; margin-bottom: 10px;
        background: #f8f9fa;
    }
    .task-text { flex-grow: 1; font-weight: 600; color: #333; font-size: 1rem; }
    .task-text.done { text-decoration: line-through; color: #8898aa; }

    /* Progress Bar Gradasi Tosca */
    .progress-bar-custom {
        background: linear-gradient(90deg, #007b8a 0%, #00d2d3 100%) !important;
        border-radius: 10px;
    }
</style>

<div class="page-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1a252f;">Detail Proyek</h2>
            <p class="mb-0 text-muted">Informasi lengkap progres pekerjaan.</p>
        </div>
        <a href="{{ route('pic.proyek') }}" class="btn btn-light shadow-sm fw-bold" style="border-radius: 8px;">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- INFO PROYEK -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header card-header-tosca border-0">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-circle-info me-2"></i>Informasi Proyek</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="info-list">
                        <li><span class="info-label">Nama Proyek</span><span class="info-value">{{ $proyek->nama_proyek }}</span></li>
                        <li><span class="info-label">Lokasi</span><span class="info-value">{{ $proyek->lokasi }}</span></li>
                        <li><span class="info-label">Nilai Kontrak</span><span class="info-value" style="color: #b02a37;">Rp {{ number_format($proyek->nilai_kontrak, 0, ',', '.') }}</span></li>
                        <li><span class="info-label">Tanggal Mulai</span><span class="info-value">{{ \Carbon\Carbon::parse($proyek->tanggal_mulai)->format('d M Y') }}</span></li>
                        <li><span class="info-label">Estimasi Selesai</span><span class="info-value">{{ \Carbon\Carbon::parse($proyek->tanggal_estimasi_selesai)->format('d M Y') }}</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- PROGRESS & PEKERJAAN -->
        <div class="col-lg-8 mb-4">
            <div class="card card-custom mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0" style="color: #333;">Progress Pekerjaan</h6>
                        <h4 class="fw-bolder mb-0" style="color: #007b8a;">{{ $proyek->progress }}%</h4>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 10px; background-color: #eaecf0;">
                        <div class="progress-bar progress-bar-custom" role="progressbar" style="width: {{ $proyek->progress }}%;" aria-valuenow="{{ $proyek->progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold mb-0" style="color: #333;"><i class="fa-solid fa-list-check me-2 text-tosca"></i>Daftar Pekerjaan</h5>
                </div>
                <div class="card-body p-4">
                    @forelse($proyek->pekerjaan as $kerja)
                        <div class="task-item">
                            <input class="task-checkbox me-3" type="checkbox" {{ $kerja->is_selesai ? 'checked' : '' }} disabled>
                            <span class="task-text {{ $kerja->is_selesai ? 'done' : '' }}">{{ $kerja->nama_pekerjaan }}</span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-clipboard-list mb-3" style="font-size: 3rem; color: #eaecf0;"></i>
                            <p>Belum ada daftar pekerjaan untuk proyek ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection