<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\Admin\SavingsPosController;
use App\Http\Controllers\Admin\SavingsAdminController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Admin\LoanAdminController;
use App\Http\Controllers\Admin\ShuController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================
// AUTH
// =========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================
// PROTECTED ROUTES
// =========================
Route::middleware('auth')->group(function () {

    Route::post('/user/pinjaman/store', [LoanController::class, 'store'])->name('user.pinjaman.store');
    
    Route::get('/notifications/mark-all', function (\Illuminate\Http\Request $request) {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        return back();
    })->name('notifications.markAll');

    // =========================
    // ADMIN (role: admin)
    // =========================
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/aboutus', function () {
                return view('general.aboutus');
            })->name('aboutus');

            Route::get('/profil', function () {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                return view('general.profil', compact('user'));
            })->name('profil');

            Route::patch('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profil.update');

            // ✅ simpanan ambil dari database
            Route::get('/simpanan', [SavingsController::class, 'index'])
                ->name('simpanan');

            Route::get('/pinjaman', [LoanController::class, 'index'])->name('pinjaman');

            Route::get('/shu', function () {
                return view('general.shu');
            })->name('shu');

            Route::get('/kelola-anggota', [MemberController::class, 'index'])
                ->name('kelola_anggota');
            Route::get('/anggota/update-status/{id}/{status}', [MemberController::class, 'updateStatus'])
                ->name('anggota.update-status');

            Route::get('/kelola-simpanan', [SavingsAdminController::class, 'index'])
                ->name('kelola_simpanan');

            Route::get('/pos-simpanan', [SavingsPosController::class, 'index'])
                ->name('pos.simpanan');

            Route::post('/pos-simpanan', [SavingsPosController::class, 'store'])
                ->name('pos.simpanan.store');

            Route::post('/kelola-simpanan/deposit', [SavingsAdminController::class, 'deposit'])
                ->name('kelola_simpanan.deposit');

            Route::get('/kelola-pinjaman', [LoanAdminController::class, 'index'])->name('kelola_pinjaman');
            Route::post('/kelola-pinjaman/pay', [LoanAdminController::class, 'pay'])->name('kelola_pinjaman.pay');

            Route::post('/kelola-pinjaman/store-member', [LoanAdminController::class, 'storeForMember'])->name('kelola_pinjaman.store_for_member');

            Route::get('/kelola-shu', [ShuController::class, 'index'])->name('kelola_shu');
            Route::post('/kelola-shu/store', [ShuController::class, 'store'])->name('kelola_shu.store');

            Route::get('/laporan', function () {
                return view('admin.laporan');
            })->name('laporan');

            Route::patch('/kelola-pinjaman/{id}/status', [LoanController::class, 'updateStatus'])->name('kelola_pinjaman.status');
            
        });


    // =========================
    // USER (role: member)
    // =========================
    Route::prefix('user')
        ->name('user.')
        ->middleware('role:member')
        ->group(function () {

            Route::get('/dashboard', [UserDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/aboutus', function () {
                return view('general.aboutus');
            })->name('aboutus');

            Route::get('/profil', function () {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                return view('general.profil', compact('user'));
            })->name('profil');

            Route::patch('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profil.update');

            // ✅ simpanan ambil dari database
            Route::get('/simpanan', [SavingsController::class, 'index'])
                ->name('simpanan');

            // Di dalam group USER (role: member)
            Route::get('/pinjaman', [LoanController::class, 'index'])->name('pinjaman');

            Route::get('/shu', function () {
                return view('general.shu');
            })->name('shu');
        });
});
