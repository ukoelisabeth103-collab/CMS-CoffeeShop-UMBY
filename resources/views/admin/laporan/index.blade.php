@extends('layouts.admin')

@section('content')

<div class="container">

    <h3>Laporan Penjualan</h3>

    <form action="{{ route('laporan.filter') }}" method="POST">

        @csrf

        <div class="row">

            <div class="col-md-4">

                <input type="date"
                       name="tanggal_awal"
                       class="form-control">

            </div>

            <div class="col-md-4">

                <input type="date"
                       name="tanggal_akhir"
                       class="form-control">

            </div>

            <div class="col-md-4">

                <button class="btn btn-primary">

                    Tampilkan

                </button>

            </div>

        </div>

    </form>

    <hr>

    <table class="table table-bordered">

        <thead>

        <tr>

            <th>No</th>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Total</th>

        </tr>

        </thead>

        <tbody>

        @foreach($pesanan as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->KODE_PESANAN }}</td>

            <td>{{ $item->TANGGAL_PESANAN }}</td>

            <td>{{ optional($item->pelanggan)->NAMA }}</td>

            <td>
                Rp {{ number_format($item->TOTAL_HARGA,0,',','.') }}
            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection