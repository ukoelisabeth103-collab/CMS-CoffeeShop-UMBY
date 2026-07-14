@extends('layouts.front')

@section('content')

<div class="container mt-5 mb-5">

    <h2 class="mb-4">
        <i class="fa fa-credit-card"></i>
        Checkout
    </h2>

    {{-- Pesan Error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="checkoutForm"
          action="{{ route('checkout.store') }}"
          method="POST">

        @csrf

        <div class="row">

            {{-- ================= DATA PELANGGAN ================= --}}
            <div class="col-md-7">

                <div class="card shadow mb-4">

                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            Data Pelanggan
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">
                                Nama
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="{{ old('nama') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Nomor HP
                            </label>

                            <input
                                type="text"
                                name="telepon"
                                class="form-control"
                                value="{{ old('telepon') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                rows="4"
                                class="form-control"
                                required>{{ old('alamat') }}</textarea>
                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Metode Pembayaran
                            </label>

                            <select
                                name="metode_pembayaran"
                                class="form-select"
                                required>

                                <option value="">
                                    -- Pilih Metode Pembayaran --
                                </option>

                                <option value="Cash">
                                    Cash
                                </option>

                                <option value="Transfer">
                                    Transfer
                                </option>

                                <option value="QRIS">
                                    QRIS
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>

            {{-- ================= RINGKASAN ================= --}}
            <div class="col-md-5">

                <div class="card shadow">

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">
                            Ringkasan Pesanan
                        </h5>

                    </div>

                    <div class="card-body">

                        <table class="table table-bordered">

                            <thead class="table-light">

                                <tr>

                                    <th>Menu</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>

                                </tr>

                            </thead>

                            <tbody>

                                @php
                                    $total = 0;
                                @endphp

                                @foreach($cart as $item)

                                    @php
                                        $subtotal = $item['harga'] * $item['qty'];
                                        $total += $subtotal;
                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $item['nama_menu'] }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item['qty'] }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($subtotal,0,',','.') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                            <tfoot>

                                <tr>

                                    <th colspan="2">
                                        Total
                                    </th>

                                    <th>
                                        Rp {{ number_format($total,0,',','.') }}
                                    </th>

                                </tr>

                            </tfoot>

                        </table>

                        <div class="d-grid gap-2">

                            <a href="{{ route('cart') }}"
                               class="btn btn-secondary">

                                <i class="fa fa-arrow-left"></i>

                                Kembali ke Keranjang

                            </a>

                            <button
                                type="button"
                                id="checkoutQRIS"
                                class="btn btn-success">

                                <i class="fa fa-check-circle"></i>

                                Konfirmasi Pesanan

                            </button>

                        </div>
<!-- ================= MODAL QRIS ================= -->

<div class="modal fade"
     id="qrisModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-success text-white">

                <h5 class="modal-title">
                    <i class="fa fa-qrcode"></i>
                    Pembayaran QRIS
                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center">

                <h5 class="mb-3">
                    Scan QR Code Berikut
                </h5>

                <img
                    src="{{ asset('images/qris.png') }}"
                    class="img-fluid border rounded p-2"
                    width="250">

                <hr>

                <h5>Total Pembayaran</h5>

                <h3 class="text-success">

                    Rp {{ number_format($total,0,',','.') }}

                </h3>

                <p class="text-muted">

                    Selesaikan pembayaran sebelum waktu habis.

                </p>

                <h2
                    id="timer"
                    class="text-danger fw-bold">

                    15:00

                </h2>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <button
                    type="button"
                    id="btnBayar"
                    class="btn btn-success">

                    Saya Sudah Bayar

                </button>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const form = document.getElementById("checkoutForm");

const metode = document.querySelector(
    "select[name='metode_pembayaran']"
);

const btnCheckout =
document.getElementById("checkoutQRIS");

const btnBayar =
document.getElementById("btnBayar");

const modal =
new bootstrap.Modal(
document.getElementById("qrisModal")
);

let menit = 15;
let detik = 0;
let interval;

btnCheckout.addEventListener("click", function(){

    if(metode.value==""){

        alert("Pilih metode pembayaran terlebih dahulu.");

        return;

    }

    if(metode.value!="QRIS"){

        form.submit();

        return;

    }

    modal.show();

    clearInterval(interval);

    menit=15;

    detik=0;

    btnBayar.disabled=false;

    interval=setInterval(function(){

        if(detik==0){

            if(menit==0){

                clearInterval(interval);

                document.getElementById("timer").innerHTML="EXPIRED";

                btnBayar.disabled=true;

                return;

            }

            menit--;

            detik=59;

        }else{

            detik--;

        }

        document.getElementById("timer").innerHTML=

        String(menit).padStart(2,'0')

        +":"

        +String(detik).padStart(2,'0');

    },1000);

});

btnBayar.addEventListener("click",function(){

    clearInterval(interval);

    form.submit();

});

</script>

@endsection
                    </div>

                </div>

            </div>

        </div>

    </form>
</div>