<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table {
            border-collapse: collapse;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        th {
            background-color: #4f46e5;
            color: #ffffff;
            font-weight: bold;
            border: 1px solid #cbd5e1;
            padding: 10px;
        }
        td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th width="50" style="background-color: #4F46E5; color: #ffffff; font-weight: bold; border: 1px solid #cbd5e1; text-align: center;">No</th>
                <th width="250" style="background-color: #4F46E5; color: #ffffff; font-weight: bold; border: 1px solid #cbd5e1; text-align: left;">Nama Matakuliah</th>
                <th width="80" style="background-color: #4F46E5; color: #ffffff; font-weight: bold; border: 1px solid #cbd5e1; text-align: center;">SKS</th>
                <th width="200" style="background-color: #4F46E5; color: #ffffff; font-weight: bold; border: 1px solid #cbd5e1; text-align: left;">Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matakuliahs as $item)
            <tr>
                <td class="text-center" style="border: 1px solid #cbd5e1; text-align: center;">{{ $loop->iteration }}</td>
                <td class="text-left" style="border: 1px solid #cbd5e1; text-align: left;">{{ $item->nama_matakuliah }}</td>
                <td class="text-center" style="border: 1px solid #cbd5e1; text-align: center;">{{ $item->sks }}</td>
                <td class="text-left" style="border: 1px solid #cbd5e1; text-align: left;">{{ $item->jurusan->nama_jurusan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
