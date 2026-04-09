@extends('layouts.app')

@section('title', 'Tambah Obat - PilReminder')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h3 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Obat</h3>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="{{ route('obat.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Obat <span class="text-danger">*</span></label>
                <input type="text" name="nama_obat"
                       class="form-control @error('nama_obat') is-invalid @enderror"
                       value="{{ old('nama_obat') }}"
                       placeholder="Contoh: Amoxicillin">
                @error('nama_obat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Dosis</label>
                <input type="text" name="dosis"
                       class="form-control @error('dosis') is-invalid @enderror"
                       value="{{ old('dosis') }}"
                       placeholder="Contoh: 500mg, 1 tablet">
                @error('dosis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Frekuensi</label>
                <select name="frekuensi" class="form-select @error('frekuensi') is-invalid @enderror">
                    <option value="">-- Pilih Frekuensi --</option>
                    <option value="1x sehari" {{ old('frekuensi') == '1x sehari' ? 'selected' : '' }}>1x sehari</option>
                    <option value="2x sehari" {{ old('frekuensi') == '2x sehari' ? 'selected' : '' }}>2x sehari</option>
                    <option value="3x sehari" {{ old('frekuensi') == '3x sehari' ? 'selected' : '' }}>3x sehari</option>
                    <option value="Setelah makan" {{ old('frekuensi') == 'Setelah makan' ? 'selected' : '' }}>Setelah makan</option>
                    <option value="Sebelum tidur" {{ old('frekuensi') == 'Sebelum tidur' ? 'selected' : '' }}>Sebelum tidur</option>
                    <option value="Sesuai kebutuhan" {{ old('frekuensi') == 'Sesuai kebutuhan' ? 'selected' : '' }}>Sesuai kebutuhan</option>
                </select>
                @error('frekuensi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Catatan</label>
                <textarea name="catatan" rows="3"
                          class="form-control @error('catatan') is-invalid @enderror"
                          placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
                <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
