
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    @include('partials.sidebar')

    <main class="main-content">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Pengembalian Barang
            </h2>
            <p class="text-gray-600">
                Daftar peminjaman yang masih memiliki barang belum dikembalikan.
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Kode Peminjaman</th>
                        <th class="p-4">Nama Peminjam</th>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Tanggal Pinjam</th>
                        <th class="p-4">Rencana Kembali</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loans as $loan)
                        <tr class="border-t">
                            <td class="p-4">
                                {{ $loans->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4">
                                {{ $loan->loan_code }}
                            </td>

                            <td class="p-4">
                                {{ $loan->borrower_name }}
                            </td>

                            <td class="p-4">
                                @foreach ($loan->details as $detail)
                                    <div>
                                        {{ $detail->item->name ?? 'Barang tidak ditemukan' }}
                                        ({{ $detail->quantity }})
                                    </div>
                                @endforeach
                            </td>

                            <td class="p-4">
                                {{ $loan->loan_date->format('d-m-Y') }}
                            </td>

                            <td class="p-4">
                                {{ $loan->expected_return_date->format('d-m-Y') }}
                            </td>

                            <td class="p-4">
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            </td>

                            <td class="p-4">
                                <a href="{{ route('returns.create', $loan) }}"
                                   class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                                    Proses Pengembalian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">
                                Tidak ada peminjaman yang menunggu pengembalian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $loans->links() }}
        </div>

    </main>
</body>
</html>
