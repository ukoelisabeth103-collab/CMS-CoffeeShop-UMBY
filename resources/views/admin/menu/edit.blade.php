@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Edit Menu</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('menu.update',$menu->ID) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Nama Menu</label>

                <input
                    type="text"
                    name="NAMA_MENU"
                    class="form-control"
                    value="{{ old('NAMA_MENU',$menu->NAMA_MENU) }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Kategori</label>

                <select
                    name="KATEGORI_ID"
                    class="form-control">

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->ID }}"
                            {{ $menu->KATEGORI_ID==$item->ID?'selected':'' }}>

                            {{ $item->NAMA_KATEGORI }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Harga</label>

                <input
                    type="number"
                    name="HARGA"
                    class="form-control"
                    value="{{ old('HARGA',$menu->HARGA) }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea
                    name="DESKRIPSI"
                    class="form-control"
                    rows="4">{{ old('DESKRIPSI',$menu->DESKRIPSI) }}</textarea>

            </div>

            <div class="mb-3">

                <label>Gambar Saat Ini</label><br>

                @if($menu->GAMBAR)

                    <img
                        src="{{ asset('gambar/'.$menu->GAMBAR) }}"
                        width="150">

                @endif

            </div>

            <div class="mb-3">

                <label>Ganti Gambar</label>

                <input
                    type="file"
                    name="GAMBAR"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="STATUS"
                    class="form-control">

                    <option value="AKTIF"
                        {{ $menu->STATUS=='AKTIF'?'selected':'' }}>
                        AKTIF
                    </option>

                    <option value="NONAKTIF"
                        {{ $menu->STATUS=='NONAKTIF'?'selected':'' }}>
                        NONAKTIF
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('menu.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection