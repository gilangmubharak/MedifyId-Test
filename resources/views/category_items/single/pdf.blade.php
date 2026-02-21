<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Printout Kategori Item</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { margin: 0 0 12px 0; }
        .meta-table { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        .meta-table td { padding: 4px 0; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .items-table th, .items-table td { border: 1px solid #777; padding: 6px; text-align: left; }
        .footer { position: fixed; left: 0; right: 0; bottom: 0; font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <h2>Printout Kategori Item</h2>

    <table class="meta-table">
        <tr>
            <td style="width: 120px;">Kode Kategori</td>
            <td style="width: 10px;">:</td>
            <td>{{ $data->kode }}</td>
        </tr>
        <tr>
            <td>Nama Kategori</td>
            <td>:</td>
            <td>{{ $data->nama }}</td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 120px;">Kode Item</th>
                <th>Nama Item</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data->masterItems as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3">Belum ada item pada kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Tanggal Cetak: {{ $printed_at }}
    </div>
</body>
</html>
