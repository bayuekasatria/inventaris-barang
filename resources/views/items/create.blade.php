
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-800 text-white px-6 py-4 flex items-center">
        <a href="{{ route('items.index') }}"
           class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200">
            ← Kembali
        </a>
        <h1 class="text-xl font-bold ml-6">Inventaris Barang</h1>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-lg shadow p-6">

            <h2 class="text-2xl font-bold mb-2">Tambah Barang</h2>
            <p class="text-gray-600 mb-6">Masukkan informasi barang inventaris.</p>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('items.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Kode Barang</label>
                    <input type="text" name="code" value="{{ old('code') }}"
                        class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Nama Barang</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full border rounded-lg p-3" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Kategori Barang</label>
                    <select name="category_id" class="w-full border rounded-lg p-3" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Jumlah Stok</label>
                    <input type="number" name="quantity" min="0"
                        value="{{ old('quantity', 0) }}"
                        class="w-full border rounded-lg p-3" required>
                </div>


                <div class="mb-4">
                    <label class="block font-semibold mb-2">Kondisi Barang</label>
                    <select name="condition" class="w-full border rounded-lg p-3" required>
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="w-full border rounded-lg p-3">{{ old('description') }}</textarea>
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
                    Simpan Barang
                </button>

            </form>
        </div>
    </main>

</body>
</html>
