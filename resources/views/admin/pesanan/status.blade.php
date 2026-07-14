@extends('layouts.admin')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">

            <h4>Ubah Status Pesanan</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('pesanan.updateStatus',$pesanan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="MENUNGGU"
                            {{ $pesanan->status=='MENUNGGU'?'selected':'' }}>
                            Menunggu
                        </option>

                        <option value="DIPROSES"
                            {{ $pesanan->status=='DIPROSES'?'selected':'' }}>
                            Diproses
                        </option>

                        <option value="SELESAI"
                            {{ $pesanan->status=='SELESAI'?'selected':'' }}>
                            Selesai
                        </option>

                    </select>

                </div>

                <button class="btn btn-success">
                    Simpan
                </button>

            </form>

        </div>

    </div>

</div>

@endsection