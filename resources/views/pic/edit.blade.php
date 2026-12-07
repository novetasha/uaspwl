@extends('layouts.master')

@section('judul', 'Edit PIC')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { background-color: #eef2f5 !important; color: #333 !important; }
    .page-wrapper {
        padding: 1.5rem 2rem; min-height: 100vh;
        background-color: #eef2f5;
        background-image: radial-gradient(circle at top right, rgba(0, 168, 181, 0.15) 0%, transparent 50%);
    }
    .card-custom {
        background-color: #ffffff !important; border: none;
        border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }
    .card-header-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important; border-radius: 15px 15px 0 0 !important;
        padding: 1rem 1.5rem;
    }
    .form-label { font-weight: 600; color: #555; font-size: 0.85rem; margin-bottom: 0.3rem; }
    .form-control {
        border-radius: 8px; border: 1px solid #ced4da;
        padding: 0.5rem 0.75rem; font-size: 0.9rem;
    }
    .form-control:focus { border-color: #007b8a; box-shadow: 0 0 0 0.25rem rgba(0, 123, 138, 0.25); }
    .btn-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important; border: none;
        padding: 0.5rem 1.5rem; font-weight: 600; border-radius: 8px;
    }
    .btn-tosca:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 123, 138, 0.3); }
</style>

<div class="page-wrapper">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card card-custom">
                <div class="card-header card-header-tosca border-0 d-flex align-items-center">
                    <i class="fa-solid fa-user-pen me-2 fs-5"></i>
                    <h5 class="mb-0 fw-bold">Form Edit PIC</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pic.update', $pic->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $pic->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pic->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <a href="{{ route('pic.index') }}" class="btn btn-light shadow-sm fw-bold px-4" style="border-radius: 8px;">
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