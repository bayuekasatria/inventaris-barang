
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    @include('partials.sidebar')

    <main class="main-content">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Riwayat Peminjaman
            </h2>
            <p class="text-gray-600">
                Daftar seluruh transaksi peminjaman barang inventaris.
            </p>
        </div>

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
                            <td class="p-3">
                                {{ $loans->firstItem() + $loop->index }}
                            </td>

                            <td class="p-3">
                                {{ $loan->loan_code }}
                            </td>

                            <td class="p-3">
                                {{ $loan->borrower_name }}
                            </td>

                            <td class="p-3">
                                @foreach ($loan->details as $detail)
                                    <div>
                                        {{ $detail->item->name ?? 'Barang tidak ditemukan' }}
                                        ({{ $detail->quantity }})
                                    </div>
                                @endforeach
                            </td>

                            <td class="p-3">
                                {{ $loan->loan_date->format('d-m-Y') }}
                            </td>

                            <td class="p-3">
                                {{ $loan->expected_return_date->format('d-m-Y') }}
                            </td>

                            <td class="p-3">
                                @if ($loan->status === 'selesai')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                        Selesai
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                        Dipinjam
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">
                                Belum ada riwayat peminjaman.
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
