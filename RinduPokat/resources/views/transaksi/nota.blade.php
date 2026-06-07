<!DOCTYPE html>
<html>

<head>
    <title>Nota Rindu Pokat</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
        }

        .text-center {
            text-align: center;
        }

        .hr {
            border-top: 1px dashed black;
            margin: 10px 0;
        }

        table {
            width: 100%;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="text-center">
        <h3>RINDU POKAT</h3>
        <p>Banjarmasin, Kalimantan Selatan</p>
    </div>
    <div class="hr"></div>
    <p style="font-size: 10px;">
        Kode: {{ $transaksi->kode_transaksi }}<br>
        Kasir: {{ $transaksi->user->name }}<br>
        Pelanggan: {{ $transaksi->nama_pembeli }}<br>
        Waktu: {{ $transaksi->created_at->format('d/m/Y H:i') }}
    </p>
    <div class="hr"></div>
    <table>
        @foreach($transaksi->items as $item)
        <tr>
            <td>{{ $item->produk->nama }} ({{ $item->jumlah }}x)</td>
            <td style="text-align: right;">{{ number_format($item->sub_total, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <div class="hr"></div>
    <table style="font-weight: bold;">
        <tr>
            <td>TOTAL</td>
            <td style="text-align: right;">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
        </tr>
    </table>
    <div class="text-center" style="margin-top: 20px; font-size: 10px;">
        Terima Kasih Atas Kunjungannya!
    </div>
</body>

</html>