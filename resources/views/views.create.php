@extends('layouts.admin')

@section('content')

<h2>Tambah Menu Kopi</h2>

<form>

    <div class="mb-3">
        <label>Nama Menu</label>
        <input type="text" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" class="form-control">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection