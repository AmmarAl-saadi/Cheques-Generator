<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\ChequeController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('cheque.index');
});

// Helper route to run migrations on live server via browser
Route::get('/run-migration', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return 'Database updated successfully! Output:<br><pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Error running migrations: ' . $e->getMessage();
    }
});

// Desktop app auto-login — only accessible from localhost (127.0.0.1)
// Electron loads this URL on startup to bypass the login screen
Route::get('/desktop-autologin', function () {
    // Security: only allow from localhost AND from the Electron desktop environment
    $isLocalhost = in_array(request()->ip(), ['127.0.0.1', '::1']);
    $isElectron = str_contains(request()->header('User-Agent'), 'Electron');
    
    if (!$isLocalhost || !$isElectron) {
        abort(403, 'Unauthorized access.');
    }

    // Already logged in — go straight to cheques
    if (auth()->check()) {
        return redirect()->route('cheque.index');
    }

    // Find the first admin user
    $admin = \App\Models\User::where('is_admin', true)->first()
          ?? \App\Models\User::first();

    // Fail-safe: If no user exists in the database, create one on the fly
    if (!$admin) {
        $admin = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@cheques-generator.com',
            'password' => \Illuminate\Support\Facades\Hash::make('Omar1992$$'),
            'is_admin' => true,
            'is_approved' => true,
        ]);
    }

    auth()->login($admin, remember: true);

    return redirect()->route('cheque.index');
})->name('desktop.autologin');


Route::middleware(['auth'])->group(function () {
    Route::get('/cheque', [ChequeController::class, 'index'])->name('cheque.index');
    Route::post('/cheque', [ChequeController::class, 'store'])->name('cheque.store');
    Route::get('/cheque/{id}', [ChequeController::class, 'show'])->name('cheque.show');
    Route::delete('/cheque/{id}', [ChequeController::class, 'destroy'])->name('cheque.destroy');
    Route::get('/history', [HistoryController::class, 'index'])->name('cheque.history');
    Route::get('/history/report', [HistoryController::class, 'report'])->name('cheque.report');
    Route::get('/history/report/pdf', [HistoryController::class, 'downloadPdf'])->name('cheque.report.pdf');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{id}/approve', [AdminController::class, 'approve'])->name('admin.users.approve');
    Route::post('/users/{id}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.users.reset-password');
    Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

require __DIR__.'/auth.php';
