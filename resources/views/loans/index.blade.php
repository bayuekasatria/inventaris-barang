blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    @include('partials.sidebar')



    <main class="main-content">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Data Peminjaman</h2>
                <p class="text-gray-600">Daftar transaksi peminjaman barang inventaris.</p>
            </div>

            <a href="{{ route('loans.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                + Tambah Peminjaman
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Kode Peminjaman</th>
                        <th class="p-3">Nama Peminjam</th>
                        <th class="p-3">Barang</th>
                        <th class="p-3">Tanggal Pinjam</th>
                        <th class="p-3">Rencana Kembali</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($loans as $loan)
                        <tr class="border-t">
                            <td class="p-3">{{ $loans->firstItem() + $loop->index }}</td>
                            <td class="p-3">{{ $loan->loan_code }}</td>
                            <td class="p-3">{{ $loan->borrower_name }}</td>
                            <td class="p-3">
                                @foreach ($loan->details as $detail)
                                    <div>
                                        {{ $detail->item->name ?? 'Barang tidak ditemukan' }}
                                        ({{ $detail->quantity }})
                                    </div>
                                @endforeach
                            </td>
                            <td class="p-3">{{ $loan->loan_date->format('d-m-Y') }}</td>
                            <td class="p-3">{{ $loan->expected_return_date->format('d-m-Y') }}</td>
                            <td class="p-3">{{ ucfirst($loan->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">
                                Belum ada transaksi peminjaman.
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