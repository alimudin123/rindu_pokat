<!DOCTYPE html>
< lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cetak Struk - {{ $transaksi->kode_transaksi ?? 'RP-'. $transaksi->id }}</title>
        <style>
            body {
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
                line-height: 1.4;
                width: 54mm;
                margin: 0 auto;
                padding: 10px 2px;
                color: #000;
            }

            .text-center {
                text-align: center;
            }

            .text-right {
                text-align: right;
            }

            .divider {
                border-top: 1px dashed #000;
                margin: 5px 0;
            }

            .header-title {
                font-size: 14px;
                font-weight: bold;
                margin-bottom: 2px;
            }

            .meta-info {
                font-size: 11px;
                margin-bottom: 5px;
            }

            .table-item {
                width: 100%;
                border-collapse: collapse;
                font-size: 11px;
            }

            .table-item td {
                vertical-align: top;
                padding: 2px 0;
            }

            .topping-text {
                font-size: 10px;
                font-style: italic;
                padding-left: 5px;
            }

            .total-section {
                margin-top: 5px;
                font-size: 12px;
                font-weight: bold;
            }

            /* --- STYLE TOMBOL KONTROL (AKAN DISEMBUNYIKAN SAAT DI-PRINT) --- */
            .area-tombol {
                margin-top: 20px;
                display: flex;
                gap: 5px;
            }

            .btn {
                display: inline-block;
                padding: 6px 12px;
                font-family: 'Poppins', sans-serif;
                font-size: 11px;
                font-weight: bold;
                text-decoration: none;
                border-radius: 4px;
                cursor: pointer;
                text-align: center;
                flex: 1;
            }

            .btn-print {
                background-color: #2d5a27;
                color: white;
                border: none;
            }

            .btn-kembali {
                background-color: #f3f4f6;
                color: #374151;
                border: 1px solid #d1d5db;
            }

            /* Trik CSS: Sembunyikan tombol saat proses print fisik berlangsung */
            @media print {
                .area-tombol {
                    display: none;
                }

                @page {
                    size: 58mm auto;
                    margin: 0;
                }

                body {
                    width: 54mm;
                }
            }
        </style>
    </head>

    <>

        <div class="text-center">
            <span class="header-title">RINDU POKAT</span><br>
            <span style="font-size: 10px;">Nikmatnya Alpukat Kocok</span><br>
            <span style="font-size: 9px;">Banjarmasin, South Kalimantan</span>
        </div>

        <div class="divider"></div>

        <div class="meta-info">
            <div>No. Nota: <b>{{ $transaksi->kode_transaksi ?? 'RP-'.$transaksi->id }}</b></div>
            <div>Tanggal : {{ $transaksi->created_at->format('d/m/Y H:i') }}</div>
            <div>Kasir : {{ $transaksi->nama_pembeli ?? 'Admin' }}</div>
        </div>

        <div class="divider"></div>

        <table class="table-item">
            <tbody>
                @foreach($transaksi->items as $item)
                <tr>
                    <td colspan="2">
                        <b>{{ $item->nama_produk }}</b>
                        @if($item->catatan)
                        <br><span class="topping-text">+ {{ $item->catatan }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>{{ $item->qty }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->qty * $item->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table class="table-item total-section">
            <tr>
                <td>TOTAL</td>
                <td class="text-right">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="divider" style="border-top: 1px solid #000;"></div>

        <div class="text-center" style="font-size: 10px; margin-top: 10px;">
            Matur Nuwun / Terima Kasih<br>
            Selamat Menikmati!
        </div>

        <div class="area-tombol">
            <button onclick="window.print()" class="btn btn-print">🖨️ Print</button>
            <a id="link-kembali" href="{{ route('laporan.index') }}" class="btn btn-kembali">⬅️ Kembali</a>
        </div>

        <div class="text-center" style="font-size: 10px; margin-top: 10px;">
            Matur Nuwun / Terima Kasih<br>
            Selamat Menikmati!
        </div>

        <script>
            // File ini dibiarkan polos tanpa redirect agar Iframe tidak looping
        </script>

        </body>

        </html>