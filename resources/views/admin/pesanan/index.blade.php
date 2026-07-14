@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Data Pesanan</h4>

        <a href="{{ route('pesanan.create') }}"
           class="btn btn-primary">
            Tambah Pesanan
        </a>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th width="320">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($pesanans as $pesanan)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $pesanan->KODE_PESANAN }}</td>

                    <td>
                        {{ $pesanan->pelanggan->NAMA ?? '-' }}
                    </td>

                    <td>
                        {{ $pesanan->TANGGAL_PESANAN }}
                    </td>

                    <td>
                        Rp {{ number_format($pesanan->TOTAL_HARGA,0,',','.') }}
                    </td>

                    <td>

                        @if($pesanan->STATUS=='MENUNGGU')

                            <span class="badge bg-warning">
                                Menunggu
                            </span>

                        @elseif($pesanan->STATUS=='DIPROSES')

                            <span class="badge bg-info">
                                Diproses
                            </span>

                        @elseif($pesanan->STATUS=='SELESAI')

                            <span class="badge bg-success">
                                Selesai
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Dibatalkan
                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $pesanan->METODE_PEMBAYARAN }}

                    </td>

              <td>
    <a href="{{ route('pesanan.show', ['pesanan' => $pesanan->attributesToArray()['ID'] ?? $pesanan->ID ?? $pesanan->id]) }}" class="btn btn-info btn-sm">
        Detail
    </a>

    <a href="{{ route('pesanan.edit', ['pesanan' => $pesanan->attributesToArray()['ID'] ?? $pesanan->ID ?? $pesanan->id]) }}" class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="{{ route('pesanan.nota', ['pesanan' => $pesanan->attributesToArray()['ID'] ?? $pesanan->ID ?? $pesanan->id]) }}" class="btn btn-success btn-sm">
        Nota
    </a>

    <a href="{{ route('pesanan.cetak', ['pesanan' => $pesanan->attributesToArray()['ID'] ?? $pesanan->ID ?? $pesanan->id]) }}" class="btn btn-danger btn-sm">
        PDF
    </a>
</td>

                        <form action="{{ route('pesanan.destroy', ['pesanan' => $pesanan->attributesToArray()['ID'] ?? $pesanan->ID ?? $pesanan->id]) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center">

                        Belum ada data pesanan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-3">

            {{ $pesanans->links() }}

        </div>

    </div>

</div>

@endsection