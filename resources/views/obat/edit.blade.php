@extends('layouts.app')

@section('title', 'Edit Obat - PilReminder')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h3 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-primary"></i>Edit Obat</h3>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="{{ route('obat.update', $obat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Obat <span class="text-danger">*</span></label>
                <input type="text" name="nama_obat"
                       class="form-control @error('nama_obat') is-invalid @enderror"
                       value="{{ old('nama_obat', $obat->nama_obat) }}"
                       placeholder="Contoh: Amoxicillin">
                @error('nama_obat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Dosis</label>
                <input type="text" name="dosis"
                       class="form-control @error('dosis') is-invalid @enderror"
                       value="{{ old('dosis', $obat->dosis) }}"
                       placeholder="Contoh: 500mg, 1 tablet">
                @error('dosis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Frekuensi</label>
                <select name="frekuensi" class="form-select @error('frekuensi') is-invalid @enderror">
                    <option value="">-- Pilih Frekuensi --</option>
                    @foreach(['1x sehari','2x sehari','3x sehari','Setelah makan','Sebelum tidur','Sesuai kebutuhan'] as $f)
                        <option value="{{ $f }}"
                            {{ old('frekuensi', $obat->frekuensi) == $f ? 'selected' : '' }}>
                            {{ $f }}
                        </option>
                    @endforeach
                </select>
                @error('frekuensi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan</label>
                <textarea name="catatan" rows="3"
                          class="form-control @error('catatan') is-invalid @enderror"
                          placeholder="Catatan tambahan (opsional)">{{ old('catatan', $obat->catatan) }}</textarea>
                @error('catatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="aktif" id="aktif"
                           {{ old('aktif', $obat->aktif) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="aktif">Obat Aktif</label>
                </div>
                <small class="text-muted">Nonaktifkan jika obat sudah tidak dikonsumsi</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
