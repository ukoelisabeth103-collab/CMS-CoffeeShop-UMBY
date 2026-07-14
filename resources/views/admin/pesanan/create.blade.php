@extends('layouts.admin')

@section('content')

<h3>Tambah Pesanan</h3>

<form action="{{ route('pesanan.store') }}"
method="POST">

@csrf

<div class="mb-3">

<label>Pelanggan</label>

<select
name="pelanggan_id"
class="form-control">

@foreach($pelanggans as $p)

<option value="{{ $p->id }}">
{{ $p->nama }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Menu</label>

<select
name="menu_id[]"
class="form-control">

@foreach($menus as $m)

<option value="{{ $m->id }}">
{{ $m->nama_menu }}
- Rp {{ number_format($m->harga) }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Qty</label>

<input
type="number"
name="qty[]"
class="form-control">

</div>

<button
class="btn btn-success">

Simpan

</button>

</form>

@endsection