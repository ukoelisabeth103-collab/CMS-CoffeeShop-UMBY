@extends('layouts.front')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">
        Keranjang Belanja
    </h2>

    @php
        $total = 0;
    @endphp

    @if(count($cart) > 0)

    <table class="table table-bordered align-middle">

        <thead class="table-dark">

            <tr>
                <th width="120">Gambar</th>
                <th>Menu</th>
                <th width="150">Harga</th>
                <th width="180">Qty</th>
                <th width="180">Subtotal</th>
                <th width="120">Aksi</th>
            </tr>

        </thead>

        <tbody>

        @foreach($cart as $item)

            @php
                $subtotal = $item['harga'] * $item['qty'];
                $total += $subtotal;
            @endphp

            <tr>

                <td>

                    <img src="{{ asset('images/'.$item['gambar']) }}"
                         width="90"
                         class="img-thumbnail">

                </td>

                <td>

                    <strong>{{ $item['nama_menu'] }}</strong>

                </td>

                <td>

                    Rp {{ number_format($item['harga'],0,',','.') }}

                </td>

                <td>

                    <a href="{{ route('cart.decrease',$item['id']) }}"
                       class="btn btn-danger btn-sm">

                        -

                    </a>

                    <span class="mx-3 fw-bold">

                        {{ $item['qty'] }}

                    </span>

                    <a href="{{ route('cart.increase',$item['id']) }}"
                       class="btn btn-success btn-sm">

                        +

                    </a>

                </td>

                <td>

                    Rp {{ number_format($subtotal,0,',','.') }}

                </td>

                <td>

                    <a href="{{ route('cart.remove',$item['id']) }}"
                       class="btn btn-danger btn-sm">

                        Hapus

                    </a>

                </td>

            </tr>

        @endforeach

        </tbody>

        <tfoot>

            <tr class="table-warning">

                <th colspan="4" class="text-end">

                    Total

                </th>

                <th>

                    Rp {{ number_format($total,0,',','.') }}

                </th>

                <th></th>

            </tr>

        </tfoot>

    </table>

    <div class="d-flex justify-content-between">

        <a href="{{ route('front.menu') }}"
           class="btn btn-secondary">

            <i class="fa fa-arrow-left"></i>

            Kembali Belanja

        </a>

        <div>

            <a href="{{ route('cart.clear') }}"
               class="btn btn-danger">

                <i class="fa fa-trash"></i>

                Kosongkan

            </a>

            <a href="{{ route('checkout') }}"
               class="btn btn-success">

                <i class="fa fa-credit-card"></i>

                Checkout

            </a>

        </div>

    </div>

    @else

    <div class="alert alert-warning">

        Keranjang masih kosong.

    </div>

    <a href="{{ route('front.menu') }}"
       class="btn btn-primary">

        Kembali ke Menu

    </a>

    @endif

</div>

@endsection