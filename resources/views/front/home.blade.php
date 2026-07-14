@extends('layouts.front')

@section('content')

<div class="container mt-5">

    <div class="text-center mb-5">
        <h2>Menu Favorit</h2>
        <p>Temukan berbagai pilihan kopi terbaik kami.</p>

        <a href="{{ route('front.menu') }}" class="btn btn-primary">
            Lihat Semua Menu
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">

        @forelse($menus as $menu)

        <div class="col-md-4 mb-4">

            <div class="card h-100 shadow">

                @if($menu->gambar)
                    <img src="{{ asset('images/'.$menu->gambar) }}"
                         class="card-img-top"
                         style="height:220px;object-fit:cover;"
                         alt="{{ $menu->nama_menu }}">
                @else
                    <img src="https://via.placeholder.com/400x220?text=Coffee"
                         class="card-img-top"
                         style="height:220px;object-fit:cover;">
                @endif

                <div class="card-body">

                    <h5>{{ $menu->nama_menu }}</h5>

                    <p class="text-muted">
                        {{ $menu->deskripsi }}
                    </p>

                    <h4 class="text-success">
                        Rp {{ number_format($menu->harga,0,',','.') }}
                    </h4>

                </div>

                <div class="card-footer text-center">

                    <a href="{{ route('cart.add',['id'=>$menu->id]) }}"
                       class="btn btn-warning w-100">

                        <i class="fa fa-cart-plus"></i>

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

        @endforelse

    </div>

</div>

@endsection