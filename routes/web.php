<?php

use App\Http\Controllers\User;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Gestor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\NotificationLinkController;

Route::get('/', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return redirect()->route($user->defaultRoute());
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'user.active', 'log.activity'])->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/home', [User\HomeController::class, 'index'])->name('home');

    Route::prefix('open')->name('notifications.')->group(function () {
        Route::get('/reservations/{reservation}', [NotificationLinkController::class, 'reservation'])
            ->name('reservations.show');
        Route::get('/issue-reports', [NotificationLinkController::class, 'issueReports'])
            ->name('issue-reports.index');
        Route::get('/issue-reports/{issueReport}', [NotificationLinkController::class, 'issueReport'])
            ->name('issue-reports.show');
    });

    Route::middleware('role:user,gestor')->group(function () {

        Route::prefix('kits')->name('user.kits.')->group(function () {
            Route::get('/', [User\KitController::class, 'index'])->name('index');
            Route::get('/{kit}', [User\KitController::class, 'show'])->name('show');
        });

        Route::prefix('equipments')->name('user.equipments.')->group(function () {
            Route::get('/', [User\EquipmentController::class, 'index'])->name('index');
            Route::get('/{equipment}', [User\EquipmentController::class, 'show'])->name('show');
        });

        Route::prefix('reservations')->name('user.reservations.')->group(function () {
            Route::get('/', [User\ReservationController::class, 'index'])->name('index');
            Route::get('/create', [User\ReservationController::class, 'create'])->name('create');
            Route::post('/', [User\ReservationController::class, 'store'])->name('store');
            Route::get('/{reservation}', [User\ReservationController::class, 'show'])->name('show');
            Route::post('/{reservation}/cancel', [User\ReservationController::class, 'cancel'])
                ->middleware('throttle:admin-actions')
                ->name('cancel');
        });

        Route::prefix('issue-reports')->name('user.issue-reports.')->group(function () {
            Route::get('/', [User\IssueReportController::class, 'index'])->name('index');
            Route::get('/create', [User\IssueReportController::class, 'create'])->name('create');
            Route::post('/', [User\IssueReportController::class, 'store'])->name('store');
            Route::get('/{issue_report}', [User\IssueReportController::class, 'show'])->name('show');
        });
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin,root')->group(function () {
        
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('equipments', Admin\EquipmentController::class);
        Route::patch('/equipments/{equipment}/status', [Admin\EquipmentController::class, 'updateStatus'])
            ->name('equipments.update-status');

        Route::resource('kits', Admin\KitController::class);
        Route::patch('/kits/{kit}/status', [Admin\KitController::class, 'updateStatus'])
            ->name('kits.update-status');

        Route::resource('categories', Admin\CategoryController::class);

        Route::resource('reservations', Admin\ReservationController::class);
        Route::post('/reservations/{reservation}/confirm', [Admin\ReservationController::class, 'confirm'])
            ->middleware('throttle:admin-actions')
            ->name('reservations.confirm');
        Route::post('/reservations/{reservation}/cancel', [Admin\ReservationController::class, 'cancel'])
            ->middleware('throttle:admin-actions')
            ->name('reservations.cancel');
        Route::post('/reservations/{reservation}/checkout', [Admin\ReservationController::class, 'checkout'])
            ->middleware('throttle:admin-actions')
            ->name('reservations.checkout');
        Route::post('/reservations/{reservation}/checkin', [Admin\ReservationController::class, 'checkin'])
            ->middleware('throttle:admin-actions')
            ->name('reservations.checkin');

        Route::resource('issue-reports', Admin\IssueReportController::class);
        Route::patch('/issue-reports/{issue_report}/accept', [Admin\IssueReportController::class, 'accept'])
            ->middleware('throttle:admin-actions')
            ->name('issue-reports.accept');
        Route::patch('/issue-reports/{issue_report}/reject', [Admin\IssueReportController::class, 'reject'])
            ->middleware('throttle:admin-actions')
            ->name('issue-reports.reject');
        Route::post('/issue-reports/{issue_report}/resolve', [Admin\IssueReportController::class, 'resolve'])
            ->middleware('throttle:admin-actions')
            ->name('issue-reports.resolve');
        Route::post('/issue-reports/{issue_report}/close', [Admin\IssueReportController::class, 'close'])
            ->middleware('throttle:admin-actions')
            ->name('issue-reports.close');
        Route::post('/issue-reports/{issue_report}/reopen', [Admin\IssueReportController::class, 'reopen'])
            ->middleware('throttle:admin-actions')
            ->name('issue-reports.reopen');

        Route::resource('sectors', Admin\SectorController::class)->except(['show']);

        Route::middleware('role:root')->group(function () {
            Route::resource('users', Admin\UserController::class);
            Route::post('/users/{user}/activate', [Admin\UserController::class, 'activate'])
                ->middleware('throttle:admin-actions')
                ->name('users.activate');
            Route::post('/users/{user}/deactivate', [Admin\UserController::class, 'deactivate'])
                ->middleware('throttle:admin-actions')
                ->name('users.deactivate');
            Route::post('/users/{user}/change-role', [Admin\UserController::class, 'changeRole'])
                ->middleware('throttle:admin-actions')
                ->name('users.change-role');
            Route::post('/users/{user}/unlock', [Admin\UserController::class, 'unlock'])
                ->middleware('throttle:admin-actions')
                ->name('users.unlock');

            Route::get('/activity-logs', [Admin\ActivityLogController::class, 'index'])
                ->name('activity-logs.index');
            Route::get('/activity-logs/{activityLog}', [Admin\ActivityLogController::class, 'show'])
                ->name('activity-logs.show');

            Route::get('/settings', [Admin\SettingController::class, 'index'])
                ->name('settings.index');
            Route::post('/settings', [Admin\SettingController::class, 'update'])
                ->middleware('throttle:admin-actions')
                ->name('settings.update');
        });
    });

    // Dashboard exclusivo do Gestor
    Route::get('/dashboard', [Gestor\DashboardController::class, 'index'])
        ->middleware('role:gestor')
        ->name('gestor.dashboard');

}); // auth, user.active, log.activity

Route::middleware(['guest', 'google.oauth.enabled'])->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::get('/auth/denied', [GoogleController::class, 'denied'])->name('auth.denied');

require __DIR__.'/auth.php';
