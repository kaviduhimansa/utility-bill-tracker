<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Models\Bill;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Controllers\Admin\UserController;
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Routes (Personal Dashboard)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        $userId = Auth::id();
        $now = Carbon::now();

        $totalBills = Bill::where('user_id', $userId)->count();
        $paidBills = Bill::where('user_id', $userId)->where('status', 'Paid')->count();
        $pendingBills = Bill::where('user_id', $userId)->where('status', 'Pending')->count();
        
        $monthlyExpense = Bill::where('user_id', $userId)
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('amount');

        $chartData = Bill::where('user_id', $userId)
            ->selectRaw('category, sum(amount) as total')
            ->groupBy('category')
            ->get();

        return view('dashboard', compact(
            'totalBills', 'paidBills', 'pendingBills', 'monthlyExpense', 'chartData'
        ));
    })->name('dashboard');

    // Utility Bill Management (CRUD + Report)
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::patch('/bills/{bill}/mark-paid', [BillController::class, 'markPaid'])->name('bills.markPaid');
    
    // PDF Report Download Route
    Route::get('/bills/report/download', [BillController::class, 'downloadReport'])->name('bills.report.download');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

require __DIR__.'/auth.php';
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // New User Management Routes
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});