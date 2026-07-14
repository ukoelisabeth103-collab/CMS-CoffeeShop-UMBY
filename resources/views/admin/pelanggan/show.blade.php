@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">
                        Detail Pelanggan
                    </h4>

                </div>

                <div class="card-body">

                    @if(session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                    @endif

                    <table class="table table-bordered">

                        <tr>
                            <th width="30%">ID Pelanggan</th>
                            <td>{{ $pelanggan->id }}</td>
                        </tr>

                        <tr>
                            <th>Nama</th>
                            <td>{{ $pelanggan->nama }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $pelanggan->email }}</td>
                        </tr>

                        <tr>
                            <th>No. Telepon</th>
                            <td>{{ $pelanggan->telepon }}</td>
                        </tr>

                        <tr>
                            <th>Alamat</th>
                            <td>{{ $pelanggan->alamat }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $pelanggan->created_at }}</td>
                        </tr>

                        <tr>
                            <th>Terakhir Diubah</th>
                            <td>{{ $pelanggan->updated_at }}</td>
                        </tr>

                    </table>

                    <div class="mt-4">

                        <a href="{{ route('pelanggan.index') }}"
                           class="btn btn-secondary">

                            <i class="fa fa-arrow-left"></i>
                            Kembali

                        </a>

                        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
                           class="btn btn-warning">

                            <i class="fa fa-edit"></i>
                            Edit

                        </a>

                        <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                <i class="fa fa-trash"></i>
                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection