@extends('layouts.master')

@section('judul', 'Kelola PIC')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { background-color: #f4f6f9 !important; color: #333 !important; }
    .page-wrapper { padding: 2rem; min-height: 100vh; }
    .card-custom {
        background-color: #ffffff !important; border: none;
        border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .btn-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important; border: none;
    }
    .table-custom th {
        border-top: none; border-bottom: 2px solid #eaecf0;
        background-color: #f8f9fa !important; color: #007b8a !important;
        font-weight: 700; text-transform: uppercase; font-size: 0.8rem;
        letter-spacing: 1px; padding: 1rem;
    }
    .table-custom td {
        vertical-align: middle; padding: 1rem;
        border-bottom: 1px solid #eaecf0; color: #333 !important;
    }

    /* Tombol Aksi Polos */
    .btn-action-plain {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.3rem 0;
        border-radius: 6px;
        text-decoration: none;
        display: block;
        width: 100%;
        text-align: center;
        transition: all 0.2s;
        border: 1px solid #dee2e6;
        color: #6c757d;
        background: transparent;
    }
    .btn-action-plain:hover {
        background: #f8f9fa;
        color: #333;
    }
    .btn-action-danger {
        color: #e63946;
        border-color: #f5c6cb;
    }
    .btn-action-danger:hover {
        background: #f8d7da;
        color: #c82333;
    }
</style>

<div class="page-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1a252f;">Kelola PIC</h2>
            <p class="mb-0 text-muted">Daftar Penanggung Jawab (PIC) proyek dari pihak klien.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-light shadow-sm fw-bold" style="border-radius: 8px;">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('pic.create') }}" class="btn btn-tosca shadow-sm fw-bold" style="border-radius: 8px;">
                <i class="fa-solid fa-plus me-1"></i> Tambah PIC
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama PIC</th>
                            <th>Email</th>
                            <th>Terdaftar Pada</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pics as $index => $pic)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $pic->name }}</td>
                            <td class="text-muted">{{ $pic->email }}</td>
                            <td class="text-muted">{{ $pic->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <a href="{{ route('pic.edit', $pic->id) }}" class="btn btn-action-plain">
                                        Edit
                                    </a>
                                    <form action="{{ route('pic.destroy', $pic->id) }}" method="POST" class="m-0 w-100" onsubmit="return confirm('Yakin ingin menghapus PIC ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-action-plain btn-action-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-users mb-3" style="font-size: 3rem; color: #eaecf0;"></i>
                                <p>Belum ada akun PIC yang terdaftar.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection