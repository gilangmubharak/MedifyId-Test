<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama kategori</th>
            <th>Nama items</th>
            <th>Nama supplier</th>
            <th>Harga</th>
            <th>Laba</th>
            <th>Harga jual</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>
                @if($item->categories->count() > 0)
                {{ $item->categories->pluck('nama')->implode(', ') }}
                @else
                -
                @endif
            </td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->supplier }}</td>
            <td>{{ $item->harga_beli }}</td>
            <td>{{ $item->laba }}</td>
            <td>{{ $item->harga_beli + ($item->harga_beli * $item->laba / 100) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
