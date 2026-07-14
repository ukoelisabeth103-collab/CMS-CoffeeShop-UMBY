@extends('layouts.front')

@section('content')

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Hubungi Kami
    </h2>

    <p class="text-center mb-4">
        Ada pertanyaan? Kirim pesan kepada kami!
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ url('/contact/send') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" class="form-control" name="name" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
            <label>Pesan</label>
            <textarea class="form-control" name="message" rows="5" required></textarea>
        </div>

        <button class="btn btn-warning">
            Kirim Pesan
        </button>

    </form>

    <hr>

    <div class="row text-center">

        <div class="col-md-4">
            <h5>📍 Lokasi</h5>
            <p>Jl. Coffee No.123</p>
        </div>

        <div class="col-md-4">
            <h5>📞 Telepon</h5>
            <p>0812-3456-7890</p>
        </div>

        <div class="col-md-4">
            <h5>✉️ Email</h5>
            <p>info@coffeeshop.com</p>
        </div>

    </div>

</div>

@endsection