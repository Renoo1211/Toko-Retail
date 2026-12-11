<html>
    <head>
        <title>Transaksi</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="p-4">
        @include('navbar')
        <div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow-lg">
            <h1 class="text-2xl font-bold mb-5">Input Transaksi</h1>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 mb-3 rounded">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('transactions.store') }}" method="post">
                @csrf
                <label for="product_id" class="text-sm">Pilih Barang</label>
                <select id="product_id" name="product_id" class="w-full border p-2 mb-3 rounded" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" @selected(old('product_id') == $p->id) @disabled($p->stok < 1)>
                            {{ $p->nama_barang }} - Rp. {{ number_format($p->harga_barang,0,',','.') }} (stok {{ $p->stok }})
                        </option>
                    @endforeach
                </select>
                <label for="qty" class="text-sm">Jumlah</label>
                <input type="number" id="qty" name="qty" min="1" value="{{ old('qty', 1) }}" class="w-full border p-2 mb-3 rounded" required>
                <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded-2xl">Simpan Transaksi</button>
            </form>
        </div>
    </body>
</html>
