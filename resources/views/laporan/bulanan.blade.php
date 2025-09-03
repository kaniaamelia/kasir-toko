@extends('layouts.laporan', ['title' => 'Laporan Bulanan'])

@section('content')

<style>
    h1 {
        color: #2c3e50;
        font-weight: bold;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    p {
        font-size: 16px;
        margin-bottom: 15px;
    }

    table {
        font-size: 14px;
    }

    thead {
        background-color: #2980b9;
        color: white;
    }

    tbody tr:hover {
        background-color: #ecf0f1;
    }

    tfoot {
        background-color: #dfe6e9;
        font-weight: bold;
    }

    th, td {
        vertical-align: middle !important;
        text-align: center;
    }

    .table-bordered th, .table-bordered td {
        border: 1px solid #bdc3c7 !important;
    }
</style>

<h1 class="text-center">Laporan Bulanan</h1>

<p>Bulan = {{ $bulan }} {{ request()->tahun }}</p>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jumlah Transaksi</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penjualan as $key => $row)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->tgl }}</td>
                <td>{{ $row->jumlah_transaksi }}</td>
                <td>{{ number_format($row->jumlah_total, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Jumlah Total</th>
            <th>{{ number_format($penjualan->sum('jumlah_total'), 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

@endsection
