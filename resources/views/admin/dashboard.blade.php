@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Dashboard Admin
    </h2>

    <div class="row">

        <div class="col-md-3">

            <div class="card bg-primary text-white mb-3">

                <div class="card-body">

                    <h5>Total Menu</h5>

                    <h2>{{ $totalMenu }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-success text-white mb-3">

                <div class="card-body">

                    <h5>Total Pelanggan</h5>

                    <h2>{{ $totalPelanggan }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-warning text-dark mb-3">

                <div class="card-body">

                    <h5>Total Pesanan</h5>

                    <h2>{{ $totalPesanan }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-danger text-white mb-3">

                <div class="card-body">

                    <h5>Total Pendapatan</h5>

                    <h4>
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </h4>

                </div>

            </div>

        </div>

    </div>

    <!-- Grafik Penjualan -->

    <div class="card shadow mt-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                Grafik Penjualan
            </h5>

        </div>

        <div class="card-body">

            <canvas id="chartPenjualan" height="100"></canvas>

        </div>

    </div>

</div>

<!-- Chart.js -->


<script>

document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('chartPenjualan');

    <div class="card-body" style="height:400px;">

    <canvas id="chartPenjualan"></canvas>

</div>

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: @json($label),
            datasets: [{
                label: 'Total Pendapatan',
                data: @json($data)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

});

</script>

</script>

@endsection