blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    @include('partials.sidebar')



    <main class="main-content">

        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            Tambah Peminjaman
        </h2>
        <p class="text-gray-600 mb-6">
            Isi data peminjam dan barang yang akan dipinjam.
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-4">
                Belum ada barang yang tersedia untuk dipinjam.
                Tambahkan barang atau periksa stok terlebih dahulu.
            </div>
        @endif

        <form action="{{ route('loans.store') }}" method="POST"
              class="bg-white p-6 rounded-lg shadow space-y-5">
            @csrf

            <div>
                <label class="block font-semibold mb-1">Nama Peminjam *</label>
                <input type="text" name="borrower_name"
                       value="{{ old('borrower_name') }}"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-1">NIK / Identitas</label>
                <input type="text" name="borrower_identity"
                       value="{{ old('borrower_identity') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-1">Bagian / Departemen</label>
                <input type="text" name="borrower_department"
                       value="{{ old('borrower_department') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-1">Nomor Telepon</label>
                <input type="text" name="borrower_phone"
                       value="{{ old('borrower_phone') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Tanggal Peminjaman *</label>
                    <input type="date" name="loan_date"
                           value="{{ old('loan_date', date('Y-m-d')) }}"
                           required
                           class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Rencana Pengembalian *</label>
                    <input type="date" name="expected_return_date"
                           value="{{ old('expected_return_date') }}"
                           required
                           class="w-full border rounded-lg p-3">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Keperluan Peminjaman</label>
                <textarea name="purpose" rows="3"
                          class="w-full border rounded-lg p-3">{{ old('purpose') }}</textarea>
            </div>

            <div class="border-t pt-5">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Barang yang Dipinjam</h3>

                    <button type="button" id="add-item"
                            class="bg-green-600 text-white px-3 py-2 rounded-lg">
                        + Tambah Barang
                    </button>
                </div>

                <div id="item-rows" class="space-y-3"></div>
            </div>

            <div class="flex justify-end gap-3 border-t pt-5">
                <a href="{{ route('loans.index') }}"
                   class="bg-gray-300 px-5 py-3 rounded-lg">
                    Batal
                </a>

                <button type="submit"
                        id="submit-button"
                        class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
                    Simpan Peminjaman
                </button>
            </div>
        </form>
    </main>

    @php
    $availableItems = $items->map(function ($item) {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'available' => $item->available_quantity,
            'unit' => $item->unit,
        ];
    })->values();
@endphp

<script>
        const availableItems = @json($availableItems);
        const itemRows = document.getElementById('item-rows');
        const addButton = document.getElementById('add-item');
        const submitButton = document.getElementById('submit-button');

        let rowIndex = 0;

        function addItemRow() {
            if (availableItems.length === 0) return;

            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-12 gap-3 items-end border p-3 rounded-lg';

            const itemField = document.createElement('div');
            itemField.className = 'md:col-span-7';

            const itemLabel = document.createElement('label');
            itemLabel.className = 'block font-semibold mb-1';
            itemLabel.textContent = 'Pilih Barang';

            const select = document.createElement('select');
            select.name = `items[${rowIndex}][item_id]`;
            select.required = true;
            select.className = 'w-full border rounded-lg p-3';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = '-- Pilih Barang --';
            select.appendChild(placeholder);

            availableItems.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `${item.name} (tersedia: ${item.available} ${item.unit})`;
                select.appendChild(option);
            });

            itemField.appendChild(itemLabel);
            itemField.appendChild(select);

            const quantityField = document.createElement('div');
            quantityField.className = 'md:col-span-3';

            const quantityLabel = document.createElement('label');
            quantityLabel.className = 'block font-semibold mb-1';
            quantityLabel.textContent = 'Jumlah';

            const quantityInput = document.createElement('input');
            quantityInput.type = 'number';
            quantityInput.name = `items[${rowIndex}][quantity]`;
            quantityInput.min = 1;
            quantityInput.value = 1;
            quantityInput.required = true;
            quantityInput.className = 'w-full border rounded-lg p-3';

            quantityField.appendChild(quantityLabel);
            quantityField.appendChild(quantityInput);

            const removeField = document.createElement('div');
            removeField.className = 'md:col-span-2';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = 'Hapus';
            removeButton.className = 'w-full bg-red-600 text-white p-3 rounded-lg';

            removeButton.addEventListener('click', () => {
                row.remove();
                if (itemRows.children.length === 0) {
                    addItemRow();
                }
            });

            removeField.appendChild(removeButton);

            row.appendChild(itemField);
            row.appendChild(quantityField);
            row.appendChild(removeField);

            itemRows.appendChild(row);
            rowIndex++;
        }

        addButton.addEventListener('click', addItemRow);

        if (availableItems.length > 0) {
            addItemRow();
        } else {
            addButton.disabled = true;
            addButton.classList.add('opacity-50', 'cursor-not-allowed');
            submitButton.disabled = true;
            submitButton.classList.add('opacity-50', 'cursor-not-allowed');
        }
    </script>

</body>
</html>
