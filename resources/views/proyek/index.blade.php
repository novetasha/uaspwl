@extends('layouts.master')

@section('judul', 'Data Proyek')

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

    /* Kotak Tombol */
    .filter-box {
        background: #ffffff;
        border-radius: 12px;
        padding: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    .btn-tosca {
        background: linear-gradient(135deg, #005f6b 0%, #007b8a 100%) !important;
        color: white !important;
        border: none;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-tosca:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 138, 0.3);
        color: white;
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

    /* Kolom Aksi: tombol sejajar horizontal */
    .aksi-wrap {
        display: flex;
        flex-wrap: nowrap;
        gap: 6px;
        justify-content: center;
    }
    .aksi-wrap form {
        margin: 0;
    }

    .btn-action-plain {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        white-space: nowrap;
        text-align: center;
        transition: all 0.2s;
        border: 1px solid #007b8a;
        color: #007b8a;
        background: transparent;
    }
    .btn-action-plain:hover {
        background: #007b8a;
        color: #fff;
    }
    .btn-action-danger {
        color: #e63946;
        border-color: #e63946;
    }
    .btn-action-danger:hover {
        background: #e63946;
        color: #fff;
    }
</style>

<div class="page-wrapper">

    <!-- Judul Halaman -->
    <div class="mb-4">
        <h1 class="page-title">DATA PROYEK</h1>
        <p class="text-muted">Kelola seluruh data proyek konstruksi CV. BGC.</p>
    </div>

    <!-- Kotak Tombol -->
    <div class="filter-box d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-light shadow-sm fw-bold" style="border-radius: 8px;">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
        <div>
            <a href="{{ route('proyek.create') }}" class="btn btn-tosca shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Proyek
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Proyek -->
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 24%;">Nama Proyek</th>
                    <th style="width: 14%;">Lokasi</th>
                    <th style="width: 13%;">PIC</th>
                    <th style="width: 14%;">Nilai Kontrak</th>
                    <th style="width: 9%;">Status</th>
                    <th style="width: 12%;">Progress</th>
                    <th class="text-center" style="width: 18%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proyek as $index => $item)
                <tr>
                    <td class="ps-4 fw-bold">{{ $index + 1 }}</td>
                    <td>
                        <div class="proyek-title">{{ $item->nama_proyek }}</div>
                        <div class="proyek-price">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/y') }}</div>
                    </td>
                    <td class="text-muted fw-semibold">{{ $item->lokasi }}</td>
                    <td class="text-muted fw-semibold">{{ $item->pic->name ?? '-' }}</td>
                    <td class="fw-bold" style="color: #b02a37;">Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}</td>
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
                    <td>
                        <div class="aksi-wrap">
                            <a href="{{ route('proyek.show', $item->id) }}" class="btn-action-plain">Detail</a>
                            <a href="{{ route('proyek.edit', $item->id) }}" class="btn-action-plain">Edit</a>
                            <form action="{{ route('proyek.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-plain btn-action-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted" style="background: white; border-radius: 10px;">
                        <i class="fa-solid fa-folder-open mb-3" style="font-size: 3rem; color: #eaecf0;"></i>
                        <p>Belum ada data proyek. Silakan tambah proyek baru.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection