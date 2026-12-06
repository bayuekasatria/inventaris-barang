<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}"
           class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200">
            ← Kembali ke Dashboard
        </a>

        <h1 class="text-xl font-bold">Inventaris Barang</h1>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-lg shadow p-6">

            <h2 class="text-2xl font-bold mb-2">Tambah Kategori</h2>
            <p class="text-gray-600 mb-6">Masukkan informasi kategori barang baru.</p>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium mb-2">Nama Kategori</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Elektronik"
                        class="w-full border rounded-lg px-4 py-2"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">Deskripsi</label>
                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Masukkan deskripsi kategori"
                        class="w-full border rounded-lg px-4 py-2"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700"
                    >
                        Simpan
                    </button>

                    <a
                        href="{{ route('dashboard') }}"
                        class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600"
                    >
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </main>

</body>
</html>
