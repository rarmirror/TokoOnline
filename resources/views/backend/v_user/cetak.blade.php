{{-- File: resources/views/backend/v_user/cetak.blade.php --}}
{{-- Sesuai modul Minggu Ke-12 hal.170-171 --}}
{{-- Halaman ini dibuka di tab baru (target="_blank") dan langsung auto-print --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <style>
        /* ======================================================
           CSS Sesuai modul hal.170 + kreasi tambahan (header)
        ====================================================== */
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        /* Header laporan (kreasi - tidak ada di modul) */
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

        /* Info perihal sesuai modul hal.170 */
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

        /* Tabel data sesuai modul hal.170 */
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
        .badge-aktif    { color: #27ae60; font-weight: bold; }
        .badge-nonaktif { color: #e74c3c; font-weight: bold; }

        /* Footer laporan (kreasi) */
        .laporan-footer {
            margin-top: 20px;
            font-size: 11px;
            text-align: right;
        }

        /* Print settings */
        @media print {
            body { margin: 10px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    {{-- ── Header Laporan (Kreasi tambahan) ─────────────────── --}}
    <div class="laporan-header">
        <h2>Projek Toko Online</h2>
        <p>Universitas Bina Sarana Informatika</p>
        <p>Web Programming. Studi Kasus Toko Online</p>
    </div>

    {{-- ── Info Perihal (Sesuai modul hal.170) ──────────────── --}}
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

    {{-- ── Tabel Data User (Sesuai modul hal.170) ───────────── --}}
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Email</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cetak as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->email }}</td>
                <td>{{ $row->nama }}</td>
                <td>
                    {{-- Sesuai modul hal.170 --}}
                    @if ($row->role == 1)
                        Super Admin
                    @elseif ($row->role == 0)
                        Admin
                    @endif
                </td>
                <td>
                    {{-- Sesuai modul hal.170 --}}
                    @if ($row->status == 1)
                        <span class="badge-aktif">Aktif</span>
                    @elseif ($row->status == 0)
                        <span class="badge-nonaktif">Non Aktif</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:12px;">
                    Tidak ada data pada rentang tanggal yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ── Footer Laporan (Kreasi tambahan) ─────────────────── --}}
    <div class="laporan-footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>

    {{--
        Script auto-print sesuai modul hal.171
        window.onload → otomatis buka dialog print saat halaman dimuat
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
