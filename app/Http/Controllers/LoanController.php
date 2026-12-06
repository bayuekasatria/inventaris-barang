<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $loans = Loan::with(['user', 'details.item'])
    ->where('status', 'dipinjam')
    ->latest()
    ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    // Menampilkan form peminjaman
    public function create()
    {
        $items = Item::where('is_active', true)
            ->where('available_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('items'));
    }

    // Menyimpan transaksi peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_identity' => ['nullable', 'string', 'max:255'],
            'borrower_department' => ['nullable', 'string', 'max:255'],
            'borrower_phone' => ['nullable', 'string', 'max:30'],
            'loan_date' => ['required', 'date'],
            'expected_return_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $loan = Loan::create([
                'user_id' => Auth::id(),
                'borrower_name' => $validated['borrower_name'],
                'borrower_identity' => $validated['borrower_identity'] ?? null,
                'borrower_department' => $validated['borrower_department'] ?? null,
                'borrower_phone' => $validated['borrower_phone'] ?? null,
                'loan_code' => 'PJM-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'loan_date' => $validated['loan_date'],
                'expected_return_date' => $validated['expected_return_date'],
                'status' => 'dipinjam',
                'purpose' => $validated['purpose'] ?? null,
            ]);

            foreach ($validated['items'] as $detail) {
                $item = Item::whereKey($detail['item_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($item->available_quantity < $detail['quantity']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                     'items' => 'Stok barang ' . $item->name . ' tidak mencukupi.',
                    ]);
                }

                $loan->details()->create([
                    'item_id' => $item->id,
                    'quantity' => $detail['quantity'],
                ]);

                $item->decrement('available_quantity', $detail['quantity']);
            }
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Peminjaman berhasil disimpan.');
    }
}
