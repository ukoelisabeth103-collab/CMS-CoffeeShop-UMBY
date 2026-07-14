@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">
Tambah Kategori
</div>

<div class="card-body">

<form action="{{ route('kategori.store') }}"
      method="POST">

@csrf

<div class="mb-3">
<label>Nama Kategori</label>
<input type="text"
       name="nama_kategori"
       class="form-control">
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi"
          class="form-control"></textarea>
</div>

<button class="btn btn-success">
Simpan
</button>

</form>

</div>

</div>

@endsection