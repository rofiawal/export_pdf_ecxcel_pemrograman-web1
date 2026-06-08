<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Matakuliah</title>
    <!-- Import Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* CSS reset & print styling */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            line-height: 1.5;
            padding: 40px;
        }
        
        /* Header styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header-title h1 {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.025em;
        }
        .header-title p {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
            font-weight: 500;
        }
        .header-meta {
            text-align: right;
            font-size: 12px;
            color: #64748b;
        }
        .header-meta p {
            margin-top: 2px;
            font-weight: 500;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 700;
            background-color: #f1f5f9;
            color: #475569;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-bottom: 30px;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 16px;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 14px 16px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 500;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc; /* Subtle zebra striping */
        }
        
        /* Specific column alignments/styles */
        .col-no {
            width: 80px;
            text-align: center;
            font-weight: 600;
            color: #94a3b8;
        }
        .col-nama {
            font-weight: 600;
            color: #1e293b;
        }
        .col-sks {
            width: 120px;
            text-align: center;
            font-weight: 700;
            color: #0f172a;
        }
        .col-jurusan {
            color: #475569;
        }

        /* Footer styling for PDF */
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 15px;
            font-weight: 500;
        }

        @media print {
            body {
                padding: 15mm;
                background-color: #ffffff;
            }
            /* Reset browser margins so our body padding acts as the exact margin */
            @page {
                size: A4;
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <div class="header-title">
            <span class="badge">Laporan Sistem Akademik</span>
            <h1>Data Matakuliah</h1>
            <p>Daftar lengkap seluruh matakuliah akademik beserta bobot SKS dan penempatan program studi.</p>
        </div>
        <div class="header-meta">
            <p><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p><strong>Waktu:</strong> {{ \Carbon\Carbon::now()->format('H:i') }} WIB</p>
            <p><strong>Total Data:</strong> {{ $matakuliahs->count() }} Matakuliah</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama Matakuliah</th>
                <th class="col-sks">SKS</th>
                <th class="col-jurusan">Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matakuliahs as $item)
            <tr>
                <td class="col-no">{{ $loop->iteration }}</td>
                <td class="col-nama">{{ $item->nama_matakuliah }}</td>
                <td class="col-sks">{{ $item->sks }}</td>
                <td class="col-jurusan">{{ $item->jurusan->nama_jurusan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak secara otomatis melalui Sistem Akademik Akademika</p>
        <p>Halaman 1 dari 1</p>
    </div>

</body>
</html>
