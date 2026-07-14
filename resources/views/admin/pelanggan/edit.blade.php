@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">
Edit Pelanggan
</div>

<div class="card-body">

<form action="{{ route('pelanggan.update',$pelanggan->id) }}"
      method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nama</label>
<input type="text"
       name="nama"
       value="{{ $pelanggan->nama }}"
       class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email"
       name="email"
       value="{{ $pelanggan->email }}"
       class="form-control">
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text"
       name="telepon"
       value="{{ $pelanggan->telepon }}"
       class="form-control">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat"
          class="form-control">{{ $pelanggan->alamat }}</textarea>
</div>

<button class="btn btn-primary">
Update
</button>

</form>

</div>

</div>

@endsection