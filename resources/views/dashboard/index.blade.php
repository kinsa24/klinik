@extends('layouts.app')

@section('title', 'Dashboard - PilReminder')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h3>
        <p class="text-muted mb-0">{{ $today->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('obat.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Obat
    </a>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-primary shadow">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-5 fw-bold">{{ $totalObat }}</div>
                    <div class="small opacity-75">Total Obat Hari Ini</div>
                </div>
                <i class="bi bi-capsule fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-success shadow">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-5 fw-bold">{{ $sudahDiminum }}</div>
                    <div class="small opacity-75">Sudah Diminum</div>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-warning shadow">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-5 fw-bold" style="color:#333">{{ $belumDiminum }}</div>
                    <div class="small" style="color:#555">Belum Diminum</div>
                </div>
                <i class="bi bi-clock fs-1 opacity-50" style="color:#555"></i>
            </div>
        </div>
    </div>
</div>

<!-- Progress Bar -->
@if($totalObat > 0)
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-1">
            <span class="fw-semibold">Progress Konsumsi Hari Ini</span>
            <span class="text-muted">{{ $sudahDiminum }}/{{ $totalObat }}</span>
        </div>
        @php $persen = $totalObat > 0 ? round(($sudahDiminum / $totalObat) * 100) : 0; @endphp
        <div class="progress" style="height: 12px; border-radius: 10px;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                 style="width: {{ $persen }}%; border-radius: 10px;">
                {{ $persen }}%
            </div>
        </div>
    </div>
</div>
@endif

<!-- Daftar Obat Hari Ini -->
<div class="card">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Obat Hari Ini</h5>
    </div>
    <div class="card-body">
        @if($obatHariIni->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada obat yang terdaftar.
                <a href="{{ route('obat.create') }}" class="d-block mt-2">+ Tambah Obat</a>
            </div>
        @else
            <div class="row g-3">
                @foreach($obatHariIni as $obat)
                    @php $diminum = $obat->sudahDiminumHariIni(); @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border {{ $diminum ? 'border-success' : 'border-warning' }}"
                             style="border-width: 2px !important;">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-2">
                                    <h6 class="fw-bold mb-0">{{ $obat->nama_obat }}</h6>
                                    @if($diminum)
                                        <span class="badge bg-success"><i class="bi bi-check-lg"></i> Diminum</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Belum</span>
                                    @endif
                                </div>
                                @if($obat->dosis)
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-capsule me-1"></i>{{ $obat->dosis }}
                                    </p>
                                @endif
                                @if($obat->frekuensi)
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-arrow-repeat me-1"></i>{{ $obat->frekuensi }}
                                    </p>
                                @endif
                                @if($obat->catatan)
                                    <p class="text-muted small mb-2 fst-italic">
                                        <i class="bi bi-chat-left-text me-1"></i>{{ $obat->catatan }}
                                    </p>
                                @endif
                                <form action="{{ route('dashboard.tandai', $obat->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    <button type="submit"
                                        class="btn w-100 btn-sm {{ $diminum ? 'btn-outline-success' : 'btn-success' }}">
                                        @if($diminum)
                                            <i class="bi bi-x-circle me-1"></i> Batalkan
                                        @else
                                            <i class="bi bi-check-circle me-1"></i> Tandai Sudah Diminum
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
