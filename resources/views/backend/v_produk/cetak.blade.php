{{-- File: resources/views/backend/v_produk/cetak.blade.php --}}
{{-- Sesuai modul Minggu Ke-12 hal.178-179 --}}
{{-- Halaman ini dibuka di tab baru (target="_blank") dan langsung auto-print --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <style>
        /* ======================================================
           CSS Sesuai modul hal.178 + kreasi tambahan
        ====================================================== */
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        /* Header laporan (kreasi) */
        .laporan-header {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .laporan-header h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }

        .laporan-header p {
            margin: 2px 0;
            font-size: 11px;
        }

        /* Tabel info perihal sesuai modul hal.178 */
        table.info-table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }

        table.info-table tr td {
            padding: 6px;
            font-weight: normal;
            border: 1px solid #ccc;
        }

        /* Tabel data sesuai modul hal.178 */
        table.data-table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #ccc;
        }

        table.data-table tr td {
            padding: 6px;
            font-weight: normal;
            border: 1px solid #ccc;
        }

        table.data-table th {
            border: 1px solid #ccc;
            padding: 6px;
            background-color: #f0f0f0;
            font-size: 12px;
        }

        /* Badge status (kreasi) */
        .status-publis { color: #27ae60; font-weight: bold; }
        .status-blok   { color: #e74c3c; font-weight: bold; }

        /* Footer (kreasi) */
        .laporan-footer {
            margin-top: 20px;
            font-size: 11px;
            text-align: right;
        }

        /* Summary (kreasi - ringkasan total) */
        .summary-box {
            margin-top: 16px;
            border: 1px solid #ccc;
            padding: 8px 12px;
            font-size: 12px;
            background: #f9f9f9;
        }

        .summary-box strong { font-size: 12px; }

        /* Print settings */
        @media print {
            body { margin: 10px; }
        }
    </style>
</head>
<body>

    {{-- ── Header Laporan (Kreasi) ───────────────────────────── --}}
    <div class="laporan-header">
        <h2>Projek Toko Online</h2>
        <p>Universitas Bina Sarana Informatika</p>
        <p>Web Programming. Studi Kasus Toko Online</p>
    </div>

    {{-- ── Info Perihal (Sesuai modul hal.178) ──────────────── --}}
    <table class="info-table">
        <tr>
            <td align="left">
                Perihal : {{ $judul }} <br>
                Tanggal Awal: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}
                s/d
                Tanggal Akhir: {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
            </td>
        </tr>
    </table>

    <p></p>

    {{-- ── Tabel Data Produk (Sesuai modul hal.178-179) ─────── --}}
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalStok  = 0;
                $totalHarga = 0;
            @endphp

            @forelse ($cetak as $row)
            @php
                $totalStok  += $row->stok;
                $totalHarga += $row->harga;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>

                {{-- Join ke tabel kategori sesuai modul hal.178 --}}
                <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>

                <td>
                    {{-- Sesuai modul hal.178-179 --}}
                    @if ($row->status == 1)
                        <span class="status-publis">Publis</span>
                    @elseif ($row->status == 0)
                        <span class="status-blok">Blok</span>
                    @endif
                </td>

                <td>{{ $row->nama_produk }}</td>

                {{-- Format harga sesuai modul hal.178 --}}
                <td>Rp. {{ number_format($row->harga, 0, ',', '.') }}</td>

                <td style="text-align:center;">{{ $row->stok }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:12px;">
                    Tidak ada data pada rentang tanggal yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ── Ringkasan Total (Kreasi) ──────────────────────────── --}}
    @if($cetak->count() > 0)
    <div class="summary-box">
        <strong>Total Produk  :</strong> {{ $cetak->count() }} item &nbsp;&nbsp;&nbsp;
        <strong>Total Stok    :</strong> {{ number_format($totalStok, 0, ',', '.') }} pcs
    </div>
    @endif

    {{-- ── Footer (Kreasi) ───────────────────────────────────── --}}
    <div class="laporan-footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>

    {{--
        Script auto-print sesuai modul hal.179
    --}}
    <script>
        window.onload = function () {
            printStruk();
        }

        function printStruk() {
            window.print();
        }
    </script>

</body>
</html>
