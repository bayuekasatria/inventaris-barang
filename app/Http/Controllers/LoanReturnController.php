<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanReturnController extends Controller
{
    // Menampilkan daftar peminjaman yang belum selesai dikembalikan
    public function index()
    {
        $loans = Loan::with(['details.item', 'returns.details'])
            ->where('status', 'dipinjam')
            ->latest()
            ->paginate(10);

        return view('returns.index', compact('loans'));
    }

    // Menampilkan formulir pengembalian
    public function create(Loan $loan)
    {
        $loan->load(['details.item', 'returns.details']);

        if ($loan->status !== 'dipinjam') {
            abort(404);
        }

        return view('returns.create', compact('loan'));
    }

    // Menyimpan proses pengembalian
    public function store(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'return_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.loan_detail_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
            'items.*.condition' => [
                'required',
                'in:baik,rusak_ringan,rusak_berat,hilang'
            ],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $loan) {
            $lockedLoan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'items' => 'Peminjaman ini sudah selesai.',
                ]);
            }

            $returnItems = [];
            $hasReturnedItem = false;

            foreach ($validated['items'] as $row) {
                $detail = LoanDetail::whereKey($row['loan_detail_id'])
                    ->where('loan_id', $lockedLoan->id)
                    ->lockForUpdate()
                    ->first();

                if (!$detail) {
                    throw ValidationException::withMessages([
                        'items' => 'Data barang peminjaman tidak ditemukan.',
                    ]);
                }

                $alreadyReturned = LoanReturnDetail::where('loan_detail_id', $detail->id)
                    ->whereHas('loanReturn', function ($query) use ($lockedLoan) {
                        $query->where('loan_id', $lockedLoan->id);
                    })
                    ->sum('quantity');

                $remaining = $detail->quantity - $alreadyReturned;
                $quantity = (int) $row['quantity'];

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah pengembalian melebihi sisa pinjaman.',
                    ]);
                }

                if ($quantity > 0) {
                    $hasReturnedItem = true;

                    $returnItems[] = [
                        'detail' => $detail,
                        'quantity' => $quantity,
                        'condition' => $row['condition'],
                        'notes' => $row['notes'] ?? null,
                    ];
                }
            }

            if (!$hasReturnedItem) {
                throw ValidationException::withMessages([
                    'items' => 'Masukkan jumlah barang yang ingin dikembalikan.',
                ]);
            }

            $return = LoanReturn::create([
                'loan_id' => $lockedLoan->id,
                'received_by' => Auth::id(),
                'return_date' => $validated['return_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($returnItems as $row) {
                $detail = $row['detail'];

                $return->details()->create([
                    'loan_detail_id' => $detail->id,
                    'quantity' => $row['quantity'],
                    'condition' => $row['condition'],
                    'notes' => $row['notes'],
                ]);

                // Stok hanya bertambah jika kondisi barang baik
                if ($row['condition'] === 'baik') {
                    $item = Item::whereKey($detail->item_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $item->increment('available_quantity', $row['quantity']);
                }
            }

            // Periksa apakah semua barang sudah dikembalikan
            $lockedLoan->load('details');

            $allReturned = true;

            foreach ($lockedLoan->details as $detail) {
                $totalReturned = LoanReturnDetail::where('loan_detail_id', $detail->id)
                    ->whereHas('loanReturn', function ($query) use ($lockedLoan) {
                        $query->where('loan_id', $lockedLoan->id);
                    })
                    ->sum('quantity');

                if ($totalReturned < $detail->quantity) {
                    $allReturned = false;
                    break;
                }
            }

            if ($allReturned) {
                $lockedLoan->update([
                    'status' => 'selesai',
                ]);
            }
        });

        return redirect()
            ->route('returns.index')
            ->with('success', 'Pengembalian barang berhasil disimpan.');
    }
}
