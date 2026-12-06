<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pengembalian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    @include('partials.sidebar')

    <main class="main-content">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Proses Pengembalian Barang
            </h2>
            <p class="text-gray-600">
                Masukkan jumlah dan kondisi barang yang dikembalikan.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Informasi Peminjaman</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">Kode Peminjaman</p>
                    <p class="font-semibold">{{ $loan->loan_code }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Nama Peminjam</p>
                    <p class="font-semibold">{{ $loan->borrower_name }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Tanggal Peminjaman</p>
                    <p class="font-semibold">
                        {{ $loan->loan_date->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Rencana Pengembalian</p>
                    <p class="font-semibold">
                        {{ $loan->expected_return_date->format('d-m-Y') }}
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('returns.store', $loan) }}" method="POST"
              class="bg-white rounded-lg shadow p-6">
            @csrf

            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Tanggal Pengembalian
                </label>
                <input type="date" name="return_date"
                       value="{{ date('Y-m-d') }}"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <h3 class="text-lg font-bold mb-4">Barang yang Dikembalikan</h3>

            @foreach ($loan->details as $detail)
                @php
                    $alreadyReturned = $loan->returns
                        ->flatMap(fn ($return) => $return->details)
                        ->where('loan_detail_id', $detail->id)
                        ->sum('quantity');

                    $remaining = $detail->quantity - $alreadyReturned;
                @endphp

                @if ($remaining > 0)
                    <div class="border rounded-lg p-4 mb-4">
                        <h4 class="font-semibold mb-2">
                            {{ $detail->item->name }}
                        </h4>

                        <p class="text-sm text-gray-600 mb-3">
                            Jumlah yang belum dikembalikan: {{ $remaining }}
                        </p>

                        <input type="hidden"
                               name="items[{{ $detail->id }}][loan_detail_id]"
                               value="{{ $detail->id }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold mb-1">
                                    Jumlah Dikembalikan
                                </label>
                                <input type="number"
                                       name="items[{{ $detail->id }}][quantity]"
                                       min="0"
                                       max="{{ $remaining }}"
                                       value="0"
                                       class="w-full border rounded-lg p-3">
                            </div>

                            <div>
                                <label class="block font-semibold mb-1">
                                    Kondisi Barang
                                </label>
                                <select
                                    name="items[{{ $detail->id }}][condition]"
                                    class="w-full border rounded-lg p-3">
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                    <option value="hilang">Hilang</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="block font-semibold mb-1">
                                Catatan Kondisi
                            </label>
                            <textarea
                                name="items[{{ $detail->id }}][notes]"
                                rows="2"
                                class="w-full border rounded-lg p-3"></textarea>
                        </div>
                    </div>
                @endif
            @endforeach

            <div class="mb-5">
                <label class="block font-semibold mb-1">
                    Catatan Pengembalian
                </label>
                <textarea name="notes" rows="3"
                          class="w-full border rounded-lg p-3"></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('returns.index') }}"
                   class="bg-gray-300 px-5 py-3 rounded-lg">
                    Batal
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                    Simpan Pengembalian
                </button>
            </div>
        </form>
    </main>
</body>
</html>
