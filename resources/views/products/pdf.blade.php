<html>
    <head>
        <meta charset="utf-8">
        <title>Tabel Item</title>
        {{-- dompdf tidak mendukung Tailwind CDN, jadi pakai CSS biasa --}}
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
            h1 { font-size: 18px; margin-bottom: 4px; }
            table { width: 100%; border-collapse: collapse; margin-top: 12px; }
            th, td { border: 1px solid #999; padding: 6px; text-align: left; vertical-align: top; }
            th { background: #d1d5db; text-align: center; }
        </style>
    </head>
    <body>
        <h1>Tabel Item Toko Retail</h1>
        <div>Dicetak: {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</div>
        <table>
            <thead>
                <tr>
                    <th>Nama Item</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>{{ $p->nama_barang }}</td>
                        <td>Rp. {{ number_format($p->harga_barang,0,',','.') }}</td>
                        <td>{{ $p->stok }}</td>
                        <td>{{ $p->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada item.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
</html>
