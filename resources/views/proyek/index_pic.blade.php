@extends('layouts.master')

@section('judul', 'Proyek Saya')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        background-color: #f4f6f9 !important; 
        color: #333 !important;
    }

    .page-wrapper {
        padding: 2rem;
        min-height: 100vh;
    }

    /* Judul Halaman */
    .page-title {
        font-size: 2rem;
        font-weight: 800;
        color: #1a252f;
        margin-bottom: 0.5rem;
    }
    .page-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background-color: #007b8a;
        margin-top: 10px;
        border-radius: 2px;
    }

    /* Kotak Pencarian & Filter */
    .filter-box {
        background: #ffffff;
        border-radius: 12px;
        padding: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #007b8a;
        box-shadow: 0 0 0 0.25rem rgba(0, 123, 138, 0.25);
    }

    .btn-search {
        background: linear-gradient(135deg, #005f6b 0%, #007b8a 100%) !important;
        color: white !important;
        border: none;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 138, 0.3);
    }

    /* Desain Tabel */
    .table-custom {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    
    /* Header tabel: teal solid senada navbar */
    .table-custom thead th {
        background-color: #006d7a !important;
        color: white !important;
        border: none;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
    .table-custom thead th:first-child { border-radius: 10px 0 0 10px; }
    .table-custom thead th:last-child { border-radius: 0 10px 10px 0; }

    .table-custom tbody tr {
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        transition: all 0.2s;
    }
    /* Hover baris: teal sangat muda */
    .table-custom tbody tr:hover {
        background-color: #e6f4f6;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 138, 0.12);
    }
    
    .table-custom tbody td {
        vertical-align: middle;
        padding: 1.2rem 1rem;
        border: none;
        border-bottom: 1px solid #f0f2f5;
        background-color: transparent;
    }
    .table-custom tbody td:first-child { border-radius: 10px 0 0 10px; }
    .table-custom tbody td:last-child { border-radius: 0 10px 10px 0; }

    /* Teks Judul Proyek */
    .proyek-title {
        color: #007b8a;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }
    .proyek-price {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Progress Bar */
    .progress-custom {
        height: 8px;
        border-radius: 10px;
        background-color: #eaecf0;
        width: 120px;
    }
    .progress-bar-custom {
        border-radius: 10px;
    }

    /* Badge Status */
    .badge-status {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.5rem 0.8rem;
        border-radius: 20px;
    }
    .badge-berjalan { background: rgba(243, 156, 18, 0.15); color: #d68910; }
    .badge-selesai { background: rgba(46, 204, 113, 0.15); color: #1e7e34; }
    .badge-baru { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
    
    /* Tombol Detail */
    .btn-detail {
        background: transparent;
        color: #007b8a;
        border: 1px solid #007b8a;
        padding: 0.4rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .btn-detail:hover {
        background: #007b8a;
        color: white;
    }
</style>

<div class="page-wrapper">
    
    <!-- Judul Halaman -->
    <div class="mb-4">
        <h1 class="page-title">PROYEK YANG DITUGASKAN</h1>
        <p class="text-muted">Kelola dan pantau seluruh proyek yang menjadi tanggung jawab Anda.</p>
    </div>

    <!-- Kotak Filter & Pencarian -->
    <div class="filter-box">
        <form action="{{ route('pic.proyek') }}" method="GET" class="row align-items-center">
            <div class="col-md-5 mb-2 mb-md-0">
                <input type="text" name="search" class="form-control" placeholder="Cari nama / lokasi proyek..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Baru" {{ request('status') == 'Baru' ? 'selected' : '' }}>Baru</option>
                    <option value="Berjalan" {{ request('status') == 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-search w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Proyek -->
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th style="width: 32%;">Proyek</th>
                    <th style="width: 15%;">Lokasi</th>
                    <th style="width: 20%;">Progres</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 8%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proyek as $item)
                <tr>
                    <td>
                        <div class="proyek-title">{{ $item->nama_proyek }}</div>
                        <div class="proyek-price">Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}</div>
                    </td>
                    <td class="text-muted fw-semibold">{{ $item->lokasi }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="progress progress-custom me-2">
                                @php
                                    $color = $item->progress == 100 ? '#2ecc71' : 'linear-gradient(90deg, #007b8a, #00d2d3)';
                                @endphp
                                <div class="progress-bar progress-bar-custom" role="progressbar" style="width: {{ $item->progress }}%; background: {{ $color }};" aria-valuenow="{{ $item->progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fw-bold" style="font-size: 0.85rem;">{{ $item->progress }}%</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                    <td>
                        @if($item->status == 'Baru')
                            <span class="badge badge-status badge-baru">Baru</span>
                        @elseif($item->status == 'Berjalan')
                            <span class="badge badge-status badge-berjalan">Berjalan</span>
                        @else
                            <span class="badge badge-status badge-selesai">Selesai</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pic.proyek.show', $item->id) }}" class="btn btn-detail">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted" style="background: white; border-radius: 10px;">
                        <i class="fa-solid fa-folder-open mb-3" style="font-size: 3rem; color: #eaecf0;"></i>
                        <p>Belum ada proyek yang ditugaskan kepada Anda.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection