@extends('layouts.master')

@section('judul', 'Dashboard')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        background-color: #f4f6f9 !important; 
        color: #333 !important;
    }

    .dashboard-wrapper {
        padding: 0 2rem 2rem 2rem;
        min-height: 100vh;
    }

    /* --- Gaya Banner Hero --- */
    .hero-banner {
        position: relative;
        background-image: url('{{ asset('img/banner-bgc.jpg') }}');
        background-size: cover;
        background-position: center;
        height: 300px;
        border-radius: 0 0 20px 20px;
        margin-bottom: 2rem;
        margin-left: -2rem;
        margin-right: -2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .hero-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to right, rgba(0, 90, 102, 0.95) 0%, rgba(0, 90, 102, 0.4) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: left;
        width: 100%;
        max-width: 1200px;
        padding: 0 2rem;
        color: white;
    }

    .hero-content h1 {
        font-size: 2.5rem;
        font-weight: 800;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        margin-bottom: 0.5rem;
    }

    .hero-content p {
        font-size: 1.1rem;
        opacity: 0.9;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }

    /* --- Gaya Kartu & Tabel --- */
    .stat-card {
        background-color: #ffffff !important;
        border: none;
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .card-solid-tosca {
        background: linear-gradient(135deg, #005a66 0%, #007b8a 100%) !important;
        color: white !important;
    }
    .card-solid-lightblue {
        background: linear-gradient(135deg, #007b8a 0%, #00a8b5 100%) !important; 
        color: white !important;
    }
    /* Warna Selesai Diubah Menjadi Biru Muda */
    .card-solid-teal {
        background: linear-gradient(135deg, #0096c7 0%, #00b4d8 100%) !important; 
        color: white !important;
    }
    .card-solid-red {
        background: linear-gradient(135deg, #8c212b 0%, #b02a37 100%) !important; 
        color: white !important;
    }

    .icon-box-white {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important; 
    }

    .table-custom th {
        border-top: none;
        border-bottom: 2px solid #eaecf0;
        background-color: #f8f9fa !important;
        color: #007b8a !important; 
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        padding: 1rem;
    }
    
    .table-custom td {
        vertical-align: middle;
        padding: 1rem;
        border-bottom: 1px solid #eaecf0;
        color: #333 !important;
        background-color: transparent !important;
    }

    .table-custom tr:hover td {
        background-color: #f8f9fa !important;
    }

    .avatar-initial {
        width: 40px;
        height: 40px;
        background: #e0f2f1 !important;
        color: #007b8a !important;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
    }

    .progress-bar-custom {
        background: linear-gradient(90deg, #007b8a 0%, #00d2d3 100%) !important; 
        border-radius: 10px;
    }

    .text-tosca { color: #007b8a !important; }
</style>

<div class="dashboard-wrapper">
    
    <!-- BANNER HERO SECTION -->
    <div class="hero-banner shadow-sm">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="mb-2">Membangun Masa Depan</h1>
            <p class="mb-0" style="font-size: 1.2rem;">CV. Bangkit Global Construction - Solusi Terpercaya Proyek Konstruksi & Renovasi Anda.</p>
        </div>
    </div>

    <!-- KONTEN DASHBOARD -->
    <div class="container-fluid px-0">
        
        <!-- HEADER (SAPAAN DI LUAR BANNER) -->
        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #333;">Dashboard Overview</h2>
                <p class="mb-0 text-muted">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>.</p>
            </div>
            <div>
                <span class="badge px-3 py-2 rounded-pill bg-white shadow-sm" style="color: #555; border: 1px solid #ddd;">
                    <i class="fa-regular fa-calendar me-2"></i> {{ date('d F Y') }}
                </span>
            </div>
        </div>

        <!-- KOTAK RINGKASAN -->
        <div class="row mb-4">
            <!-- Total Proyek -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card card-solid-tosca h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase mb-2" style="font-size: 0.75rem; font-weight: 700; opacity: 0.9;">Total Proyek</p>
                            <h2 class="mb-0 fw-bold text-white">{{ $totalProyek }}</h2>
                        </div>
                        <div class="icon-box-white">
                            <i class="fa-solid fa-building"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Berjalan -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card card-solid-lightblue h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase mb-2" style="font-size: 0.75rem; font-weight: 700; opacity: 0.9;">Berjalan</p>
                            <h2 class="mb-0 fw-bold text-white">{{ $proyekBerjalan }}</h2>
                        </div>
                        <div class="icon-box-white">
                            <i class="fa-solid fa-person-digging"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Selesai (Sekarang Biru) -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card card-solid-teal h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase mb-2" style="font-size: 0.75rem; font-weight: 700; opacity: 0.9;">Selesai</p>
                            <h2 class="mb-0 fw-bold text-white">{{ $proyekSelesai }}</h2>
                        </div>
                        <div class="icon-box-white">
                            <i class="fa-solid fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Nilai Kontrak (Owner Only) -->
            @if(Auth::user()->role == 'owner')
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card card-solid-red h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase mb-2" style="font-size: 0.75rem; font-weight: 700; opacity: 0.9;">Nilai Kontrak</p>
                            <h4 class="mb-0 fw-bold text-white">Rp {{ number_format($totalNilaiKontrak, 0, ',', '.') }}</h4>
                        </div>
                        <div class="icon-box-white">
                            <i class="fa-solid fa-money-bill-trend-up"></i>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- BARIS KEDUA: TABEL PROYEK & BAR CHART -->
        <div class="row">
            <!-- TABEL PROYEK TERBARU (Kiri) -->
            <div class="col-lg-8 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #eaecf0;">
                        <h5 class="mb-0 fw-bold" style="color: #333;">Proyek Terbaru</h5>
                        <a href="{{ route('proyek.index') }}" class="btn btn-sm btn-light text-tosca fw-bold">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Nama Proyek</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($proyekTerbaru as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-initial">{{ substr($item->nama_proyek, 0, 1) }}</div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold" style="color: #333;">{{ $item->nama_proyek }}</h6>
                                                    <small class="text-muted">{{ $item->pic->name ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ $item->lokasi }}</td>
                                        <td>
                                            @if($item->status == 'Baru')
                                                <span class="badge px-3 rounded-pill bg-secondary">Baru</span>
                                            @elseif($item->status == 'Berjalan')
                                                <span class="badge px-3 rounded-pill" style="background: rgba(0, 168, 181, 0.2); color: #007b8a;">Berjalan</span>
                                            @else
                                                <span class="badge px-3 rounded-pill" style="background: rgba(0, 123, 138, 0.2); color: #005a66;">Selesai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-3 fw-bold text-tosca" style="font-size: 0.8rem;">{{ $item->progress }}%</span>
                                                <div class="progress" style="height: 6px; width: 80px; border-radius: 10px; background-color: #eaecf0;">
                                                    <div class="progress-bar progress-bar-custom" role="progressbar" style="width: {{ $item->progress }}%;" aria-valuenow="{{ $item->progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-folder-open mb-3" style="font-size: 3rem; color: #eaecf0;"></i>
                                            <p>Belum ada data proyek.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BAR CHART (Kanan) -->
            <div class="col-lg-4 mb-4">
                <div class="card stat-card h-100">
                    <div class="card-header bg-white border-0 py-3" style="border-bottom: 1px solid #eaecf0;">
                        <h5 class="mb-0 fw-bold" style="color: #333;">Statistik Status Proyek</h5>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center p-4">
                        <div style="position: relative; height: 250px; width: 100%;">
                            <canvas id="barChartStatus"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK BAR CHART (Sesuai Tema CV. BGC) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('barChartStatus').getContext('2d');
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Baru', 'Berjalan', 'Selesai'],
                datasets: [{
                    label: 'Jumlah Proyek',
                    data: [{{ $proyekBaru }}, {{ $proyekBerjalan }}, {{ $proyekSelesai }}],
                    backgroundColor: [
                        '#005a66', // Tosca Gelap (Baru)
                        '#00a8b5', // Biru Langit (Berjalan)
                        '#b02a37'  // Merah Marun (Selesai)
                    ],
                    borderColor: [
                        '#004a55',
                        '#008a95',
                        '#8c212b'
                    ],
                    borderWidth: 1,
                    borderRadius: 8,
                    barThickness: 40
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
                                return ` ${context.raw} Proyek`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { family: 'Segoe UI' } },
                        grid: { borderDash: [5, 5] }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 13, weight: 'bold', family: 'Segoe UI' } }
                    }
                }
            }
        });
    });
</script>
@endsection