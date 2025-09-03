@extends ('layouts.laporan', ['title' => 'Laporan Harian'])

@section('content')

<style>
    h1 {
        color: #2c3e50;
        font-weight: bold;
        margin-bottom: 20px;
    }

    p {
        font-size: 16px;
        margin-bottom: 15px;
    }

    table {
        font-size: 14px;
    }

    thead {
        background-color: #3498db;
        color: white;
    }

    tbody tr:hover {
        background-color: #ecf0f1;
    }

    tbody tr.batal {
        background-color: #f8d7da !important;
    }

    tfoot {
        background-color: #f1f1f1;
        font-weight: bold;
    }

    th, td {
        vertical-align: middle !important;
    }

    .note-batal {
        font-size: 12px;
        color: #e74c3c;
        display: block;
        margin-top: 2px;
    }

    .summary-box {
        margin-top: 20px;
        padding: 15px;
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .summary-box h5 {
        margin-bottom: 10px;
        font-weight: bold;
    }

    .summary-box ul {
        padding-left: 20px;
        margin: 0;
    }
</style>

<h1 class="text-center">Laporan Harian</h1>

<p>Tanggal : {{ date('d/m/Y', strtotime(request()->tanggal)) }}</p>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>No. Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Status</th>
            <th>Waktu</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penjualan as $key => $row)
        <tr class="{{ strtolower($row->status) === 'batal' ? 'batal' : '' }}">
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->nomor_transaksi }}</td>
            <td>{{ $row->nama_pelanggan ?? 'Pelanggan' }}</td>
            <td>{{ $row->nama_kasir }}</td>
            <td>{{ ucwords($row->status) }}</td>
            <td>{{ date('H:i:s', strtotime($row->tanggal)) }}</td>
            <td>
                @if(strtolower($row->status) === 'batal')
                    <del>{{ number_format($row->total, 0, ',', '.') }}</del>
                @else
                    {{ number_format($row->total, 0, ',', '.') }}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6">Jumlah Total (tidak termasuk batal)</th>
            <th>{{ number_format($total_valid, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

{{-- Ringkasan Transaksi --}}
<style>
    .summary-box {
        margin-top: 20px;
    }
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    .summary-item {
        padding: 15px;
        border-radius: 8px;
        color: white;
        font-weight: bold;
        text-align: center;
    }
    .bg-blue { background-color: #3498db; }
    .bg-green { background-color: #27ae60; }
    .bg-red { background-color: #e74c3c; }
    .bg-dark-green { background-color: #2ecc71; }
    .bg-dark-red { background-color: #c0392b; }
</style>

<div class="summary-box">
    <h5>Ringkasan Transaksi</h5>
    <div class="summary-grid">
        <div class="summary-item bg-blue">
            Total Transaksi <br>
            {{ $penjualan->count() }}
        </div>
        <div class="summary-item bg-red">
            Transaksi Batal <br>
            {{ $penjualan->where('status', 'batal')->count() }}
        </div>

        <div class="summary-item bg-dark-red">
            Total Nominal Batal <br>
            Rp{{ number_format($penjualan->where('status', 'batal')->sum('total'), 0, ',', '.') }}
        </div>
    </div>
</div>


@endsection
