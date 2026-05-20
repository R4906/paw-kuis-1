@extends('layouts.app')
@section('title', 'Tambah Fakultas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Fakultas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('fakultas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Fakultas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_fakultas"
                               class="form-control @error('nama_fakultas') is-invalid @enderror"
                               value="{{ old('nama_fakultas') }}"
                               placeholder="Contoh: Fakultas Teknologi Informasi">
                        @error('nama_fakultas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Dekan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dekan"
                               class="form-control @error('nama_dekan') is-invalid @enderror"
                               value="{{ old('nama_dekan') }}"
                               placeholder="Contoh: Dr. Budi Santoso, M.Kom">
                        @error('nama_dekan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('fakultas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

