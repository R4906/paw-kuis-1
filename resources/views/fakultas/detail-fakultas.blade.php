@extends('layouts.app')
@section('title', 'Detail Fakultas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Detail Fakultas</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Nama Fakultas</th>
                        <td>{{ $fakultas->nama_fakultas }}</td>
                    </tr>
                    <tr>
                        <th>Nama Dekan</th>
                        <td>{{ $fakultas->nama_dekan }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>{{ $fakultas->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
                <a href="{{ route('fakultas.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection