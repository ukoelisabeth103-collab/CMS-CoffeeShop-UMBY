@extends('layouts.front')

@section('content')

<div class="container mt-5">

    <h2 class="text-center mb-5">
        Daftar Menu Coffee Shop
    </h2>

    <div class="row">

        @forelse($menus as $menu)

        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                @if(!empty($menu->gambar))
                    <img src="{{ asset('uploads/menu/'.$menu->gambar) }}"
                         class="card-img-top"
                         style="height:250px;object-fit:cover;">
                @endif

                <div class="card-body">

                    <h4>{{ $menu->nama_menu }}</h4>

                    <p>{{ $menu->deskripsi }}</p>

                    <h5 class="text-success">
                        Rp {{ number_format($menu->harga,0,',','.') }}
                    </h5>

                    <a href="#" class="btn btn-primary">
                        Tambah ke Keranjang
                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">
            <div class="alert alert-warning">
                Belum ada menu yang tersedia.
            </div>
        </div>

        @endforelse

    </div>

</div>

@endsection