@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">
Edit Kategori
</div>

<div class="card-body">

<form action="{{ route('kategori.update',$kategori->id) }}"
      method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nama Kategori</label>
<input type="text"
       name="nama_kategori"
       value="{{ $kategori->nama_kategori }}"
       class="form-control">
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea name="deskripsi"
          class="form-control">{{ $kategori->deskripsi }}</textarea>
</div>

<button class="btn btn-primary">
Update
</button>

</form>

</div>

</div>

@endsection