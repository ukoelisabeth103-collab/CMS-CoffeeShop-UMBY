@extends('layouts.admin') {{-- Sesuaikan jika layout utama admin Anda bernama 'layouts.app' --}}

@section('content')
<div class="container-fluid px-4 py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa fa-users me-2"></i>Data Pelanggan / Member</h2>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
            <i class="fa fa-user-plus"></i> Tambah Pelanggan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3" width="60">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Status Akif</th>
                            <th class="text-center" width="220">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $row)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ ($pelanggan->currentPage() - 1) * $pelanggan->perPage() + $loop->iteration }}
                                </td>
                                <td class="fw-bold text-secondary">
                                    {{ $row->NAMA_PELANGGAN ?? $row->NAMA ?? 'Tanpa Nama' }}
                                </td>
                                <td>
                                    {{ $row->EMAIL ?? '-' }}
                                </td>
                                <td>
                                    {{ $row->TELEPON ?? $row->NO_TELP ?? '-' }}
                                </td>
                                <td>
                                    @if(($row->STATUS ?? 'Aktif') == 'Aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Non-Aktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php 
                                        $idPelanggan = $row->attributesToArray()['ID'] ?? $row->ID ?? $row->id; 
                                    @endphp

                                    <a href="{{ route('pelanggan.edit', ['pelanggan' => $idPelanggan]) }}" 
                                       class="btn btn-warning btn-sm text-white me-1">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('pelanggan.destroy', ['pelanggan' => $idPelanggan]) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fa fa-folder-open fa-2x d-block mb-2"></i>
                                    Belum ada data pelanggan terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-end">
        {{ $pelanggan->links() }}
    </div>

</div>
@endsection