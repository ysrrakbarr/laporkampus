<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('landing');
Route::post('/midtrans/notification', [DashboardController::class, 'midtransNotification'])->name('midtrans.notification');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/verify-email', function (Request $request) {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('dashboard')
            : view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/verify-email/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->route('dashboard')->with('success', 'Email berhasil diverifikasi.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::prefix('user')->name('user.')->middleware(['role:user', 'verified'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
        Route::get('/reports', [DashboardController::class, 'historyReport'])->name('reports.index');
        Route::get('/reports/create', [DashboardController::class, 'createReport'])->name('reports.create');
        Route::post('/reports', [DashboardController::class, 'storeReport'])->name('reports.store');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/reports', [DashboardController::class, 'adminReports'])->name('reports.index');
        Route::get('/history', [DashboardController::class, 'adminHistory'])->name('history.index');
        Route::get('/payments', [DashboardController::class, 'adminPayments'])->name('payments.index');
        Route::post('/payments/{report}', [DashboardController::class, 'storeAdminPayment'])->name('payments.store');
        Route::post('/payments/{payment}/sync', [DashboardController::class, 'syncAdminPayment'])->name('payments.sync');
        Route::patch('/reports/{report}/status', [DashboardController::class, 'updateReportStatus'])->name('reports.status');
        Route::get('/categories', [DashboardController::class, 'adminCategories'])->name('categories.index');
        Route::post('/categories', [DashboardController::class, 'storeAdminCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [DashboardController::class, 'destroyAdminCategory'])->name('categories.destroy');
        Route::get('/facilities', [DashboardController::class, 'adminFacilities'])->name('facilities.index');
        Route::get('/users', [DashboardController::class, 'adminUsers'])->name('users.index');
    });

    Route::prefix('maintenance')->name('maintenance.')->middleware('role:maintenance')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'maintenanceDashboard'])->name('dashboard');
        Route::get('/tasks', [DashboardController::class, 'maintenanceTasks'])->name('tasks.index');
        Route::patch('/tasks/{report}/status', [DashboardController::class, 'updateMaintenanceStatus'])->name('tasks.status');
        Route::get('/history', [DashboardController::class, 'maintenanceHistory'])->name('history.index');
        Route::get('/wallet', [DashboardController::class, 'maintenanceWallet'])->name('wallet.index');
        Route::post('/wallet/payout', [DashboardController::class, 'updateMaintenancePayout'])->name('wallet.payout');
        Route::get('/profile', [DashboardController::class, 'maintenanceProfile'])->name('profile');
        Route::post('/profile/password', [DashboardController::class, 'updateMaintenancePassword'])->name('profile.password');
    });

    Route::redirect('/laporan/buat', '/user/reports/create')->name('report.create');
    Route::redirect('/laporan/riwayat', '/user/reports')->name('report.history');
    Route::redirect('/profil', '/user/profile')->name('profile');
});
