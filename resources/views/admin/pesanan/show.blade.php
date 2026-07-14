@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        Detail Pesanan
    </div>

    <div class="card-body">

        <h5>Data Pelanggan</h5>

        <table class="table table-bordered">
            <tr>
                <th>Nama Pelanggan</th>
                <td>{{ $pesanan->pelanggan->nama }}</td>
            </tr>

            <tr>
                <th>Tanggal</th>
                <td>{{ $pesanan->tanggal }}</td>
            </tr>
        </table>

        <h5>Detail Menu</h5>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

            @foreach($pesanan->details as $detail)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    {{ $detail->menu->nama_menu }}
                </td>

                <td>
                    {{ $detail->qty }}
                </td>

                <td>
                    Rp {{ number_format($detail->harga) }}
                </td>

                <td>
                    Rp {{ number_format($detail->subtotal) }}
                </td>
            </tr>

            @endforeach

            </tbody>
        </table>

        <h4>
            Total :
            Rp {{ number_format($pesanan->total) }}
        </h4>

        <a href="{{ route('pesanan.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </div>
    <form action="{{ route('pesanan.status', $pesanan->ID) }}" method="POST">

    @csrf
    @method('PATCH')

    <div class="mb-3">

        <label class="form-label">
            Status Pesanan
        </label>

        <select
            name="STATUS"
            class="form-select">

            <option value="MENUNGGU"
                {{ $pesanan->STATUS == 'MENUNGGU' ? 'selected' : '' }}>
                MENUNGGU
            </option>

            <option value="DIPROSES"
                {{ $pesanan->STATUS == 'DIPROSES' ? 'selected' : '' }}>
                DIPROSES
            </option>

            <option value="SELESAI"
                {{ $pesanan->STATUS == 'SELESAI' ? 'selected' : '' }}>
                SELESAI
            </option>

            <option value="DIBATALKAN"
                {{ $pesanan->STATUS == 'DIBATALKAN' ? 'selected' : '' }}>
                DIBATALKAN
            </option>

        </select>

    </div>

    <button
        type="submit"
        class="btn btn-success">

        Simpan Status

    </button>

</form>

</div>

@endsection