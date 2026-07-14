@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa fa-mug-hot me-2"></i>Manajemen Data Menu Kopi</h2>
        <a href="{{ route('menu.create') }}" class="btn btn-primary">
            <i class="fa fa-plus-circle me-1"></i> Tambah Menu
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
                            <th class="ps-3" width="80">ID</th>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            @php 
                                $idMenu = $menu->attributesToArray()['ID'] ?? $menu->ID ?? $menu->id; 
                            @endphp
                            <tr>
                                <td class="ps-3 fw-semibold text-muted">
                                    {{ $idMenu }}
                                </td>
                                <td>
                                    @if($menu->GAMBAR)
                                        <img src="{{ asset('images/' . $menu->GAMBAR) }}" alt="{{ $menu->NAMA_MENU }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <span class="text-muted small">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-secondary">
                                    {{ $menu->NAMA_MENU }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $menu->kategori->NAMA_KATEGORI ?? $menu->kategori->NAMA ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="fw-medium text-success">
                                    Rp {{ number_format($menu->HARGA, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($menu->STATUS == 'Tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('menu.edit', ['menu' => $idMenu]) }}" class="btn btn-warning btn-sm text-white me-1">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('menu.destroy', ['menu' => $idMenu]) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini dari database?')">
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fa fa-coffee fa-2x d-block mb-2 text-black-50"></i>
                                    Belum ada data menu kopi di database Oracle Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(method_exists($menus, 'links'))
        <div class="mt-3 d-flex justify-content-end">
            {{ $menus->links() }}
        </div>
    @endif

</div>
@endsection