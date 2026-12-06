
<?php

use App\Http\Controllers\LoanReturnController;
use App\Models\Loan;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Route;

// Halaman awal menuju login
Route::get('/', function () {
    return redirect()->route('login');
});

// Semua halaman aplikasi wajib login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'categoryCount' => Category::count(),
            'itemCount' => Item::count(),
            'activeLoanCount' => Loan::where('status', 'dipinjam')->count(),
            'recentLoans' => Loan::with('details.item')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    })->name('dashboard');

    // Manajemen kategori
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Manajemen barang
    Route::resource('items', ItemController::class)
        ->except(['show']);

    // Peminjaman barang
    Route::resource('loans', LoanController::class)
        ->only(['index', 'create', 'store']);

    // Riwayat peminjaman
    Route::get('/loan-history', function () {
        $loans = Loan::with(['user', 'details.item', 'returns.details'])
            ->latest()
            ->paginate(10);

        return view('loans.history', compact('loans'));
    })->name('loans.history');

    // Pengembalian barang
    Route::get('/returns', [LoanReturnController::class, 'index'])
        ->name('returns.index');

    Route::get('/returns/{loan}/create', [LoanReturnController::class, 'create'])
        ->name('returns.create');

    Route::post('/returns/{loan}', [LoanReturnController::class, 'store'])
        ->name('returns.store');
});
