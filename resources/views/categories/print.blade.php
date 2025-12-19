<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print Kategori</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px;
            text-align: left;
        }
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>DATA MASTER KATEGORI</h2>

    <div class="info">
        <strong>Kode Kategori :</strong> {{ $category->kode }} <br>
        <strong>Nama Kategori :</strong> {{ $category->nama }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Item</th>
                <th width="30%">Nama Item</th>
                <th width="20%">Jenis</th>
                <th width="15%">Harga Beli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($category->masterItems as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jenis }}</td>
                <td>Rp {{ number_format($item->harga_beli,0,',','.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;">
                    Tidak ada item pada kategori ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ $printed_at->format('d-m-Y H:i:s') }}
    </footer>

</body>
</html>
