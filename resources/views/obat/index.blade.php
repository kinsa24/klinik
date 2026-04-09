@extends('layouts.app')

@section('title', 'Data Obat - PilReminder')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-capsule me-2 text-primary"></i>Data Obat</h3>
    <a href="{{ route('obat.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Obat
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($obatList->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada data obat.
                <a href="{{ route('obat.create') }}" class="d-block mt-2">+ Tambah Obat Pertama</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Nama Obat</th>
                            <th>Dosis</th>
                            <th>Frekuensi</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($obatList as $i => $obat)
                        <tr>
                            <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $obat->nama_obat }}</td>
                            <td>{{ $obat->dosis ?? '-' }}</td>
                            <td>{{ $obat->frekuensi ?? '-' }}</td>
                            <td class="text-muted fst-italic" style="max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ $obat->catatan ?? '-' }}
                            </td>
                            <td>
                                @if($obat->aktif)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('obat.edit', $obat->id) }}"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('obat.destroy', $obat->id) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus obat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
