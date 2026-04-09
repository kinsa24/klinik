@extends('layouts.app')

@section('title', 'Riwayat Mingguan - PilReminder')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-week me-2 text-primary"></i>Riwayat Mingguan</h3>
        <p class="text-muted mb-0">
            {{ $startOfWeek->translatedFormat('d F') }} – {{ $endOfWeek->translatedFormat('d F Y') }}
        </p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3">
    @foreach($riwayatMinggu as $hari)
        @php
            $isToday = $hari['tanggal']->isToday();
            $persen  = $hari['total'] > 0 ? round(($hari['diminum'] / $hari['total']) * 100) : 0;
            $warna   = $persen == 100 ? 'success' : ($persen >= 50 ? 'warning' : 'danger');
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 {{ $isToday ? 'border-primary border-2' : '' }}">
                <div class="card-header bg-white border-0 pb-0 pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold">{{ $hari['tanggal']->translatedFormat('l') }}</span>
                            @if($isToday)
                                <span class="badge bg-primary ms-1">Hari ini</span>
                            @endif
                            <div class="text-muted small">{{ $hari['tanggal']->format('d/m/Y') }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-{{ $warna }} fs-6">{{ $hari['diminum'] }}/{{ $hari['total'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($hari['total'] > 0)
                        <div class="progress mb-3" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar bg-{{ $warna }}"
                                 style="width: {{ $persen }}%; border-radius: 10px;"></div>
                        </div>
                        @if($hari['konsumsi']->isNotEmpty())
                            <ul class="list-unstyled mb-0">
                                @foreach($hari['konsumsi'] as $k)
                                    <li class="d-flex align-items-center mb-1">
                                        @if($k->sudah_diminum)
                                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        @else
                                            <i class="bi bi-x-circle-fill text-danger me-2"></i>
                                        @endif
                                        <span class="small">
                                            {{ $k->obat->nama_obat ?? '-' }}
                                            @if($k->sudah_diminum && $k->waktu_minum)
                                                <span class="text-muted">({{ \Carbon\Carbon::parse($k->waktu_minum)->format('H:i') }})</span>
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @else
                        <p class="text-muted text-center small mb-0 py-2">
                            <i class="bi bi-dash-circle me-1"></i>Tidak ada data
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Ringkasan Minggu -->
<div class="card mt-4">
    <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart me-2 text-primary"></i>Ringkasan Minggu Ini</h6>
        @php
            $totalSemua   = collect($riwayatMinggu)->sum('total');
            $diminumSemua = collect($riwayatMinggu)->sum('diminum');
            $persenTotal  = $totalSemua > 0 ? round(($diminumSemua / $totalSemua) * 100) : 0;
        @endphp
        <div class="row text-center">
            <div class="col-4">
                <div class="fs-4 fw-bold text-primary">{{ $totalSemua }}</div>
                <div class="text-muted small">Total Dosis</div>
            </div>
            <div class="col-4">
                <div class="fs-4 fw-bold text-success">{{ $diminumSemua }}</div>
                <div class="text-muted small">Sudah Diminum</div>
            </div>
            <div class="col-4">
                <div class="fs-4 fw-bold text-{{ $persenTotal == 100 ? 'success' : ($persenTotal >= 50 ? 'warning' : 'danger') }}">
                    {{ $persenTotal }}%
                </div>
                <div class="text-muted small">Kepatuhan</div>
            </div>
        </div>
    </div>
</div>
@endsection
