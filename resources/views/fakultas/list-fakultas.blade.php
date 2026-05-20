@extends('layouts.app')
@section('title', 'Data Fakultas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-building me-2"></i>Data Fakultas</h4>
    <a href="{{ route('fakultas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Fakultas
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Fakultas</th>
                    <th>Nama Dekan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fakultas as $item)
                <tr>
                    <td>{{ $loop->iteration + ($fakultas->currentPage() - 1) * $fakultas->perPage() }}</td>
                    <td>{{ $item->nama_fakultas }}</td>
                    <td>{{ $item->nama_dekan }}</td>
                    <td class="text-center">
                        <a href="{{ route('fakultas.show', $item->id) }}" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('fakultas.edit', $item->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('fakultas.destroy', $item->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $fakultas->links() }}</div>
@endsection