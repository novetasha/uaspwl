@extends('layouts.master')

@section('judul', 'Detail Proyek')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Latar Belakang Berwarna (Abu-abu Kebiruan) */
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

    .btn-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-tosca:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 138, 0.3);
        color: white !important;
    }
    
    /* Info List */
    .info-list { list-style: none; padding: 0; margin: 0; }
    .info-list li {
        padding: 12px 0; border-bottom: 1px dashed #eaecf0;
        display: flex; justify-content: space-between; align-items: center;
    }
    .info-list li:last-child { border-bottom: none; }
    .info-label { color: #8898aa; font-weight: 600; font-size: 0.9rem; }
    .info-value { color: #1a252f; font-weight: 700; text-align: right; }

    /* List Pekerjaan */
    .task-item {
        display: flex; align-items: center; padding: 15px;
        border: 1px solid #eaecf0; border-radius: 10px; margin-bottom: 10px;
        transition: all 0.2s; background: #f8f9fa; /* Sedikit abu-abu agar kontras dgn card putih */
    }
    .task-item:hover { border-color: #007b8a; background: #e0f2f1; }
    .task-checkbox { width: 20px; height: 20px; margin-right: 15px; cursor: pointer; accent-color: #007b8a; }
    .task-text { flex-grow: 1; font-weight: 600; color: #333; font-size: 1rem; }
    .task-text.done { text-decoration: line-through; color: #8898aa; }
    
    /* Warna Header Card */
    .card-header-tosca {
        background: linear-gradient(135deg, #007b8a 0%, #00a8b5 100%) !important;
        color: white !important;
        border-radius: 15px 15px 0 0 !important;
    }
</style>

<div class="page-wrapper">
    
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1a252f;">Detail Proyek</h2>
            <p class="mb-0 text-muted">Informasi lengkap dan progres pekerjaan proyek.</p>
        </div>
        <a href="{{ route('proyek.index') }}" class="btn btn-light shadow-sm fw-bold" style="border-radius: 8px;">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- KOLOM KIRI: INFO PROYEK -->
        <div class="col-lg-4 mb-4">
            <div class="card card-custom h-100">
                <!-- Header Card Berwarna Tosca -->
                <div class="card-header card-header-tosca border-0 pt-4 px-4 pb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-circle-info me-2"></i>Informasi Proyek</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="info-list">
                        <li>
                            <span class="info-label">Nama Proyek</span>
                            <span class="info-value">{{ $proyek->nama_proyek }}</span>
                        </li>
                        <li>
                            <span class="info-label">Lokasi</span>
                            <span class="info-value">{{ $proyek->lokasi }}</span>
                        </li>
                        <li>
                            <span class="info-label">PIC</span>
                            <span class="info-value">{{ $proyek->pic->name ?? '-' }}</span>
                        </li>
                        <li>
                            <span class="info-label">Nilai Kontrak</span>
                            <span class="info-value" style="color: #b02a37;">Rp {{ number_format($proyek->nilai_kontrak, 0, ',', '.') }}</span>
                        </li>
                        <li>
                            <span class="info-label">Tanggal Mulai</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($proyek->tanggal_mulai)->format('d M Y') }}</span>
                        </li>
                        <li>
                            <span class="info-label">Estimasi Selesai</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($proyek->tanggal_estimasi_selesai)->format('d M Y') }}</span>
                        </li>
                        <li>
                            <span class="info-label">Status</span>
                            @if($proyek->status == 'Baru')
                                <span class="badge bg-secondary px-3 rounded-pill">Baru</span>
                            @elseif($proyek->status == 'Berjalan')
                                <span class="badge bg-warning text-dark px-3 rounded-pill">Berjalan</span>
                            @else
                                <span class="badge bg-success px-3 rounded-pill">Selesai</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: PROGRESS & PEKERJAAN -->
        <div class="col-lg-8 mb-4">
            <!-- Kotak Progress -->
            <div class="card card-custom mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0" style="color: #333;">Progress Pekerjaan</h6>
                        <h4 class="fw-bolder mb-0" style="color: #007b8a;">{{ $proyek->progress }}%</h4>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 10px; background-color: #eaecf0;">
                        <div class="progress-bar" role="progressbar" style="width: {{ $proyek->progress }}%; background: linear-gradient(90deg, #007b8a, #00d2d3); border-radius: 10px;" aria-valuenow="{{ $proyek->progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>

            <!-- Daftar Pekerjaan -->
            <div class="card card-custom">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0" style="color: #333;"><i class="fa-solid fa-list-check me-2 text-tosca"></i>Daftar Pekerjaan</h5>
                    <small class="text-muted">Centang jika pekerjaan selesai</small>
                </div>
                <div class="card-body p-4">
                    
                    @forelse($proyek->pekerjaan as $kerja)
                        <div class="task-item">
                            <!-- Form Centang (Update Progress) -->
                            <form action="{{ route('pekerjaan.toggle', $kerja->id) }}" method="POST" class="d-flex align-items-center w-100 m-0">
                                @csrf
                                @method('PUT')
                                <input class="task-checkbox" type="checkbox" onChange="this.form.submit()" {{ $kerja->is_selesai ? 'checked' : '' }}>
                                <span class="task-text {{ $kerja->is_selesai ? 'done' : '' }}">{{ $kerja->nama_pekerjaan }}</span>
                            </form>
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