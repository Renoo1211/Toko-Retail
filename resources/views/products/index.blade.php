<html>
    <head>
        <title>Tabel Item</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="p-4">
        @include('navbar')
        <h1 class="text-2xl font-bold mb-5">Tabel Item Toko Retail</h1>
        <button onclick="toggle_modal()" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">+ Tambah Item</button>
        <a href="{{ route('products.pdf') }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded-2xl ml-2">Save as PDF</a>
        <div class="mt-5 border border-gray-300 rounded-2xl overflow-hidden shadow-sm">
            <table class="table-auto w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Nama Item</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Harga</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Stok</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Deskripsi</th>
                        <th class="border-b border-r last:border-r-0 border-gray-300 p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="[&>tr:last-child>td]:border-b-0">
                    @foreach ($products as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">{{ $p->nama_barang }}</td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">Rp. {{ number_format($p->harga_barang,0,',','.') }}</td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">{{ $p->stok }}</td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3">{{ $p->deskripsi }}</td>
                            <td class="border-b border-r last:border-r-0 border-gray-300 p-3 text-center">
                                <div class="flex items-center justify-center gap-4">
                                    <button onclick="toggle_edit({{ $p }})" class="text-green-500 font-medium">
                                        <span class="material-icons">edit</span>
                                    </button>
                                    <button onclick="if(confirm('Yakin ingin menghapus Item ini?')) { document.getElementById('form-delete{{ $p->id }}').submit() }" class="text-red-600 font-medium">
                                        <span class="material-icons">delete</span>
                                    </button>
                                    <form id="form-delete{{ $p->id }}" action="{{ route('products.destroy', $p->id) }}" method="post" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Modal Tambah -->
        <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
                <form action="{{ route('products.store') }}" method="post">
                    @csrf
                    <label for="nama_barang" class="text-sm">Nama Barang</label>
                    <input type="text" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="harga_barang" class="text-sm">Harga Barang</label>
                    <input type="number" name="harga_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="stok" class="text-sm">Stok Barang</label>
                    <input type="number" name="stok" class="w-full border p-2 mb-3 rounded" required>
                    <label for="deskripsi" class="text-sm">Deskripsi Barang</label>
                    <textarea name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>
                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="toggle_modal()" class="text-gray-500">Batal</button>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
        {{-- modal edit: --}}
        <div id="modal-edit-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-4">Edit Item</h2>
                <form id="form-edit" method="post">
                    @csrf
                    @method('PUT')
                    <label for="nama_barang" class="text-sm">Nama Barang</label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="harga" class="text-sm">Harga</label>
                    <input type="number" id="edit_harga" name="harga_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="stok" class="text-sm">Stok</label>
                    <input type="number" id="edit_stok" name="stok" class="w-full border p-2 mb-3 rounded" required>
                    <label for="deskripsi" class="text-sm">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="w-full border p-2 mb-3 rounded"></textarea>
                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="document.getElementById('modal-edit-item').classList.replace('flex','hidden')" class="text-gray-500">Batal</button>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-2xl">Update</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal Tambah
        <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
                <form action="{{ route('products.store') }}" method="post">
                    @csrf
                    <label for="nama_barang" class="text-sm">Nama Barang</label>
                    <input type="text" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="harga_barang" class="text-sm">Harga Barang</label>
                    <input type="number" name="harga_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="stok" class="text-sm">Stok Barang</label>
                    <input type="number" name="stok" class="w-full border p-2 mb-3 rounded" required>
                    <label for="deskripsi" class="text-sm">Deskripsi Barang</label>
                    <textarea name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>
                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="toggle_modal()" class="text-gray-500">Batal</button>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">Simpan</button>
                    </div>
                </form>
            </div>
        </div> -->
        <script>
            function toggle_modal() {
                const modal = document.getElementById('modal-tambah-item');
                modal.classList.toggle('hidden');
                modal.classList.toggle('flex');
            }
            function toggle_edit(item) {
                const modal = document.getElementById('modal-edit-item');
                // atur route pada action form secara dinamis
                document.getElementById('form-edit').action = '/products/' + item.id;
                // isi value input form dengan data item yang dipilih
                document.getElementById('edit_nama_barang').value = item.nama_barang;
                document.getElementById('edit_harga').value = item.harga_barang;
                document.getElementById('edit_stok').value = item.stok;
                document.getElementById('edit_deskripsi').value = item.deskripsi;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        </script>
    </body>
</html>