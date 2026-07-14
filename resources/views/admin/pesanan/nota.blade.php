<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{

font-family: DejaVu Sans;

font-size:13px;

}

table{

width:100%;

border-collapse:collapse;

}

table th,
table td{

border:1px solid black;

padding:6px;

}

.text-center{

text-align:center;

}

.text-right{

text-align:right;

}

</style>

</head>

<body>

<h2 class="text-center">

COFFEE SHOP

</h2>

<hr>

<b>Kode Pesanan :</b>

{{ $pesanan->kode_pesanan }}

<br>

<b>Tanggal :</b>

{{ \Carbon\Carbon::parse($pesanan->tanggal_pesanan)->format('d-m-Y') }}

<br>

<b>Nama :</b>

{{ $pesanan->pelanggan->nama }}

<br>

<b>Telepon :</b>

{{ $pesanan->pelanggan->telepon }}

<br>

<b>Alamat :</b>

{{ $pesanan->pelanggan->alamat }}

<br>

<b>Metode Pembayaran :</b>

{{ $pesanan->metode_pembayaran }}

<br><br>

<table>

<thead>

<tr>

<th>No</th>

<th>Menu</th>

<th>Qty</th>

<th>Harga</th>

<th>Subtotal</th>

</tr>

</thead>

<tbody>

@foreach($pesanan->detail as $item)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $item->menu->nama_menu }}

</td>

<td>

{{ $item->jumlah }}

</td>

<td>

Rp {{ number_format($item->harga,0,',','.') }}

</td>

<td>

Rp {{ number_format($item->subtotal,0,',','.') }}

</td>

</tr>

@endforeach

</tbody>

<tfoot>

<tr>

<th colspan="4" class="text-right">

TOTAL

</th>

<th>

Rp {{ number_format($pesanan->total_harga,0,',','.') }}

</th>

</tr>

</tfoot>

</table>

<br><br>

<div class="text-center">

Terima kasih telah berbelanja di Coffee Shop

</div>

</body>

</html>