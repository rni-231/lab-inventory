
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 5px;
            vertical-align: top;
        }

        th {
            background: #eeeeee;
            text-align: center;
        }

        .filters {
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <h2>LAPORAN PEMINJAMAN INVENTARIS</h2>

    <div class="subtitle">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>

    <div class="filters">
        <strong>Filter laporan:</strong><br>
        Barang: {{ $filters['search'] ?? 'Semua' }} |
        Status: {{ $filters['status'] ?? 'Semua' }} |
        Peminjam: {{ $filters['borrower'] ?? 'Semua' }} |
        Jenis: {{ $filters['borrower_type'] ?? 'Semua' }} |
        Tanggal: {{ $filters['date_from'] ?? '-' }} s/d {{ $filters['date_to'] ?? '-' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Transaksi</th>
                <th>Nama Peminjam</th>
                <th>Identitas</th>
                <th>Jenis Peminjam</th>
                <th>Barang</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Aktual Kembali</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row['transaction_number'] ?? '-' }}</td>
                    <td>{{ $row['borrower'] ?? '-' }}</td>
                    <td>{{ $row['identity'] ?? '-' }}</td>
                    <td>{{ $row['borrower_type'] ?? '-' }}</td>
                    <td>{{ $row['items'] ?? '-' }}</td>
                    <td>{{ $row['loan_date'] ?? '-' }}</td>
                    <td>{{ $row['return_date'] ?? '-' }}</td>
                    <td>{{ $row['actual_return_date'] ?? '-' }}</td>
                    <td>{{ $row['status'] ?? '-' }}</td>
                    <td>{{ $row['notes'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center;">
                        Tidak ada data peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
