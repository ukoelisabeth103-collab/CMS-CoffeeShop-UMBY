@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Tambah Menu Baru (Oracle DB)</h2>
        <a href="{{ route('menu.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Waduh!</strong> Ada masalah dengan inputan Anda:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_menu" class="form-label font-weight-bold">Nama Menu</label>
                        <input type="text" class="form-control" id="nama_menu" name="nama_menu" placeholder="Contoh: Caramel Latte" value="{{ old('nama_menu') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="kategori_id" class="form-label font-weight-bold">Kategori Menu</label>
                        <select class="form-control" id="kategori_id" name="kategori_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->ID }}" {{ old('kategori_id') == $kategori->ID ? 'selected' : '' }}>
                                    {{ $kategori->NAMA_KATEGORI }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="harga" class="form-label font-weight-bold">Harga (Rp)</label>
                        <input type="number" step="0.01" class="form-control" id="harga" name="harga" placeholder="Contoh: 28000" value="{{ old('harga') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label font-weight-bold">Status Menu</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Habis" {{ old('status') == 'Habis' ? 'selected' : '' }}>Habis</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label font-weight-bold">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Tuliskan komposisi atau detail rasa produk..." required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="gambar" class="form-label font-weight-bold">Foto Produk</label>
                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
                    <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal ukuran file 2MB.</small>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa fa-save"></i> Simpan ke Database
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection