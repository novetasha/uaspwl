@extends('layouts.master')

@section('judul', 'Proyek Saya')

@section('content')
<div class="container-fluid mt-4">
    <h3>Proyek Saya</h3>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Proyek</th>
                        <th>Lokasi</th>
                        <th>Nilai Kontrak</th>
                        <th>Progress</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyek as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_proyek }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}</td>
                        <td>{{ $item->progress }}%</td>
                        <td>
                            <a href="{{ route('pic.proyek.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada proyek yang ditugaskan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection