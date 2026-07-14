@extends('layouts.front')

@section('content')

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Nota Pesanan</h3>
        </div>

        <div class="card-body">

            <div class="row mb-4">

                <div class="col-md-6">

                    <h5>Data Pelanggan</h5>

                    <table class="table table-borderless">

                        <tr>
                            <td>Nama</td>
                            <td>: {{ $pesanan->pelanggan->NAMA }}</td>
                        </tr>

                        <tr>
                            <td>Email</td>
                            <td>: {{ $pesanan->pelanggan->EMAIL }}</td>
                        </tr>

                        <tr>
                            <td>No HP</td>
                            <td>: {{ $pesanan->pelanggan->TELEPON }}</td>
                        </tr>

                        <tr>
                            <td>Alamat</td>
                            <td>: {{ $pesanan->pelanggan->ALAMAT }}</td>
                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <h5>Informasi Pesanan</h5>

                    <table class="table table-borderless">

                        <tr>
                            <td>Kode Pesanan</td>
                            <td>: {{ $pesanan->kode_pesanan }}</td>
                        </tr>

                        <tr>
                            <td>Tanggal</td>
                            <td>: {{ \Carbon\Carbon::parse($pesanan->tanggal_pesanan)->format('d-m-Y H:i') }}</td>
                        </tr>

                        <tr>
                            <td>Status</td>
                            <td>: {{ $pesanan->status }}</td>
                        </tr>

                        <tr>
                            <td>Metode Pembayaran</td>
                            <td>: {{ $pesanan->metode_pembayaran }}</td>
                        </tr>

                    </table>

                </div>

            </div>

            <table class="table table-bordered">

                <thead class="table-dark">

                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($pesanan->detail as $detail)

                    <tr>

                        <td>{{ $detail->menu->nama_menu }}</td>

                        <td>
                            Rp {{ number_format($detail->harga,0,',','.') }}
                        </td>

                        <td>
                            {{ $detail->jumlah }}
                        </td>

                        <td>
                            Rp {{ number_format($detail->subtotal,0,',','.') }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

                <tfoot>

                    <tr>

                        <th colspan="3" class="text-end">
                            Total
                        </th>

                        <th>
                            Rp {{ number_format($pesanan->total_harga,0,',','.') }}
                        </th>

                    </tr>

                </tfoot>

            </table>

            <div class="text-center mt-4">

                <a href="{{ route('home') }}" class="btn btn-primary">
                    Kembali ke Home
                </a>

                <a href="{{ route('pesanan.cetak',$pesanan->id) }}"
                   class="btn btn-danger">
                    Cetak PDF
                </a>

            </div>

        </div>

    </div>

</div>

@endsection