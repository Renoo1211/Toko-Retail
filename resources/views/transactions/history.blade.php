<html>
    <head>
        <title>Riwayat Transaksi</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="p-4">
        @include('navbar')
        <h1 class="text-2xl font-bold mb-5 flex items-center gap-2">
            <span class="material-icons text-red-600">history</span>
            Riwayat Transaksi Penjualan
        </h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-3 rounded">{{ session('success') }}</div>
        @endif

        <div class="border border-gray-300 rounded-2xl overflow-hidden shadow-sm">
            <table class="table-auto w-full text-center border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Waktu Transaksi</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">No Nota</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Daftar Item</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">QTY</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="[&>tr:last-child>td]:border-b-0">
                    @forelse ($transactions as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">{{ $t->created_at->timezone('Asia/Jakarta')->format('d M Y - H:i') }} WIB</td>
                            <td class="border-b border-r border-gray-300 p-3 text-blue-600">{{ $t->no_nota }}</td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">
                                @foreach ($t->details as $d)
                                    <div class="bg-yellow-100 rounded px-2 py-1 text-left">{{ $d->nama_barang }}</div>
                                @endforeach
                            </td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">
                                @foreach ($t->details as $d)
                                    <div class="py-1 font-bold">{{ $d->qty }}</div>
                                @endforeach
                            </td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">Rp. {{ number_format($t->total,0,',','.') }}</td>
                        </tr>
                    @empty
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 text-gray-500" colspan="5">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </body>
</html>
