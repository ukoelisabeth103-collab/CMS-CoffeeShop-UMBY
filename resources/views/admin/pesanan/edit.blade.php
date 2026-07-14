@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">
Edit Pesanan
</div>

<div class="card-body">

<form action="{{ route('pesanan.update',$pesanan->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Pelanggan</label>

<select
name="pelanggan_id"
class="form-control">

@foreach($pelanggans as $p)

<option
value="{{ $p->id }}"
{{ $pesanan->pelanggan_id == $p->id ? 'selected' : '' }}>

{{ $p->nama }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-warning">
Update
</button>

<a href="{{ route('pesanan.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@endsection