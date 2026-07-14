@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">
Tambah Pelanggan
</div>

<div class="card-body">

<form action="{{ route('pelanggan.store') }}"
      method="POST">

@csrf

<div class="mb-3">
<label>Nama</label>
<input type="text"
       name="nama"
       class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email"
       name="email"
       class="form-control">
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text"
       name="telepon"
       class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat"
          class="form-control"></textarea>
</div>

<button class="btn btn-success">
Simpan
</button>

</form>

</div>

</div>

@endsection