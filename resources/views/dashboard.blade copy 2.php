@extends('layouts.admin')

@section('content')

<h3 class="mb-4">Dashboard Coffee Shop</h3>

<div class="row">

    <div class="col-md-3">
        <div class="card card-stat shadow">
            <div class="card-body">
                <h6>Total Menu</h6>
                <h2>20</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat shadow">
            <div class="card-body">
                <h6>Total Pesanan</h6>
                <h2>125</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat shadow">
            <div class="card-body">
                <h6>Pelanggan</h6>
                <h2>80</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat shadow">
            <div class="card-body">
                <h6>Pendapatan</h6>
                <h2>15 Jt</h2>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4 shadow">

    <div class="card-header">
        Menu Terlaris
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th>No</th>
                <th>Menu</th>
                <th>Harga</th>
            </tr>

            <tr>
                <td>1</td>
                <td>Espresso</td>
                <td>Rp 18.000</td>
            </tr>

            <tr>
                <td>2</td>
                <td>Latte</td>
                <td>Rp 25.000</td>
            </tr>

        </table>

    </div>

</div>

@endsection