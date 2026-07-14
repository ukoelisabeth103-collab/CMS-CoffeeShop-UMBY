@extends('layouts.front')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">
        Daftar Menu Coffee Shop
    </h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">

        @forelse($menus as $menu)

            <div class="col-md-3 mb-4">

                <div class="card h-100 shadow">

                    @if(!empty($menu->gambar))
                        <img src="{{ asset('images/'.$menu->gambar) }}"
                             class="card-img-top"
                             style="height:200px;object-fit:cover;"
                             alt="{{ $menu->nama_menu }}">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Coffee"
                             class="card-img-top"
                             style="height:200px;object-fit:cover;"
                             alt="Coffee">
                    @endif

                    <div class="card-body">

                        <h5>{{ $menu->nama_menu }}</h5>

                        <p class="text-muted">
                            {{ $menu->deskripsi }}
                        </p>

                        <h5 class="text-success">
                            Rp {{ number_format($menu->harga,0,',','.') }}
                        </h5>

                    </div>

                    <div class="card-footer">

                        <a href="{{ route('cart.add', ['id' => $menu->id]) }}"
                           class="btn btn-primary w-100">
                            Tambah ke Keranjang
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Belum ada menu.
                </div>
            </div>
            <form method="GET">

    <input type="text"
           name="search"
           class="form-control"
           placeholder="Cari menu...">

</form>
        @endforelse

    </div>

</div>

@endsection