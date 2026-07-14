@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        Data Kategori

        <a href="{{ route('kategori.create') }}"
           class="btn btn-primary float-end">
           Tambah Kategori
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>

            @foreach($kategoris as $kategori)

            <tr>
                <td>{{ $kategori->id }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>{{ $kategori->deskripsi }}</td>

                <td>

                    <a href="{{ route('kategori.edit',$kategori->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('kategori.destroy',$kategori->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>

                    </form>

                </td>
            </tr>

            @endforeach

        </table>

    </div>

</div>

@endsection