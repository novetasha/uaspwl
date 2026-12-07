@extends('layouts.master')

@section('judul', 'Rekap Bulanan')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

    .card-header-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
        border-radius: 15px 15px 0 0 !important;
        padding: 1rem 1.5rem;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.5rem 1rem;
        font-size: 0.95rem;
    }

    .btn-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
        border: none;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }
    .btn-tosca:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 123, 138, 0.3);
        color: white !important;
    }

    .table-custom th {
        border-top: none;
        border-bottom: 2px solid #eaecf0;
        background-color: #f8f9fa !important;
        color: #007b8a !important; 
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 1px;
        padding: 1rem;
    }
    .table-custom td {
        vertical-align: middle;
        padding: 1rem;
        border-bottom: 1px solid #eaecf0;
        font-size: 0.9rem;
    }
</style>

<div class="page-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1a252f;">Rekap Bulanan</h2>
            <p class="mb-0 text-muted">Laporan total nilai kontrak proyek per bulan.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-light shadow-sm fw-bold" style="border-radius: 8px;">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- FILTER BULAN & TAHUN -->
    <div class="card card-custom mb-4">
        <div class="card-body p-4">
            <form action="{{ route('rekap.index') }}" method="GET" class="row align-items-end">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label fw-bold">Bulan</label>
                    <select name="bulan" class="form-select">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 10)) }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label fw-bold">Tahun</label>
                    <select name="tahun" class="form-select">
                        @for($i = date('Y') - 2; $i <= date('Y') + 2; $i++)
                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-tosca w-100">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- HASIL REKAP & CHART -->
    <div class="row">
        <!-- Kolom Kiri: Total Nilai & Tabel -->
        <div class="col-lg-7 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header card-header-tosca border-0">
                    <h5 class="mb-0 fw-bold">Total Nilai Kontrak — {{ date('F', mktime(0, 0, 0, $bulan, 10)) }} {{ $tahun }}</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-success" style="background-color: #d1e7dd; border-color: #badbcc; color: #0f5132;">
                        <h3 class="mb-0 fw-bold">Rp {{ number_format($totalNilaiKontrak, 0, ',', '.') }}</h3>
                    </div>

                    <div class="table-responsive mt-4">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">No</th>
                                    <th>Nama Proyek</th>
                                    <th>Lokasi</th>
                                    <th>Nilai Kontrak</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proyek as $index => $item)
                                <tr>
                                    <td class="ps-3 fw-bold">{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_proyek }}</td>
                                    <td>{{ $item->lokasi }}</td>
                                    <td class="fw-bold" style="color: #333;">Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}</td>
                                    <td>
                                        @if($item->status == 'Baru')
                                            <span class="badge bg-secondary px-3 rounded-pill">Baru</span>
                                        @elseif($item->status == 'Berjalan')
                                            <span class="badge bg-warning text-dark px-3 rounded-pill">Berjalan</span>
                                        @else
                                            <span class="badge bg-success px-3 rounded-pill">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-folder-open mb-3" style="font-size: 3rem; color: #eaecf0;"></i>
                                        <p>Tidak ada proyek di bulan ini.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Bar Chart -->
        <div class="col-lg-5 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white border-0 py-3" style="border-bottom: 1px solid #eaecf0;">
                    <h5 class="mb-0 fw-bold" style="color: #333;">Grafik Nilai Kontrak Proyek</h5>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center p-4">
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="chartRekap"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK BAR CHART REKAP -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartRekap').getContext('2d');
        
        // Ambil data dari PHP (Blade) dan ubah ke format JSON
        const labels = {!! json_encode($proyek->pluck('nama_proyek')) !!};
        const dataKontrak = {!! json_encode($proyek->pluck('nilai_kontrak')) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Kontrak (Rp)',
                    data: dataKontrak,
                    backgroundColor: '#007b8a', // Warna Tosca
                    borderColor: '#005a66',
                    borderWidth: 1,
                    borderRadius: 6,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            },
                            font: { family: 'Segoe UI' }
                        },
                        grid: { borderDash: [5, 5] }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 11, weight: 'bold', family: 'Segoe UI' },
                            maxRotation: 45, // Miringkan label jika nama proyek panjang
                            minRotation: 45
                        }
                    }
                }
            }
        });
    });
</script>
@endsection