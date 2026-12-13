<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\CandidateController as AdminCandidateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeletionRequestController as AdminDeletionRequestController;
use App\Http\Controllers\Admin\ElectionController as AdminElectionController;
use App\Http\Controllers\Admin\PoliticalPartyController as AdminPoliticalPartyController;
use App\Http\Controllers\Admin\PositionController as AdminPositionController;
use App\Http\Controllers\Admin\RegistrationApprovalController as AdminRegistrationApprovalController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CandidatePhotoController;
use App\Http\Controllers\GeographyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\CandidateController as UserCandidateController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\DeletionRequestController as UserDeletionRequestController;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'siteName' => Setting::getValue('site_name', 'Nationwide Philippine Election Candidate Management System'),
    ]);
})->name('home');

Route::get('/privacy-policy', function () {
    return view('privacy-policy', [
        'siteName' => Setting::getValue('site_name', 'Nationwide Philippine Election Candidate Management System'),
    ]);
})->name('privacy-policy');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:register')
        ->name('register.store');
});

Route::middleware(['auth', 'approved'])->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        return redirect()->route(
            $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
        );
    })->name('dashboard');

    Route::get('/candidates/{candidate}/photo', CandidatePhotoController::class)
        ->withTrashed()
        ->name('candidates.photo');

    Route::prefix('geography')
        ->name('geography.')
        ->middleware('throttle:geography')
        ->group(function (): void {
            Route::get('/provinces', [GeographyController::class, 'provinces'])->name('provinces');
            Route::get('/cities-municipalities', [GeographyController::class, 'citiesMunicipalities'])->name('cities');
            Route::get('/barangays', [GeographyController::class, 'barangays'])->name('barangays');
        });

    Route::prefix('user')
        ->name('user.')
        ->middleware('role:user')
        ->group(function (): void {
            Route::get('/dashboard', UserDashboardController::class)->name('dashboard');

            Route::resource('candidates', UserCandidateController::class)->except(['destroy']);
            Route::post('/candidates/{candidate}/deletion-requests', [UserDeletionRequestController::class, 'store'])
                ->name('candidates.deletion-requests.store');

            Route::get('/deletion-requests', [UserDeletionRequestController::class, 'index'])
                ->name('deletion-requests.index');

            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::get('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');
        });

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function (): void {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::get('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');

            Route::resource('candidates', AdminCandidateController::class)->except(['show']);
            Route::get('/candidates/{candidate}', [AdminCandidateController::class, 'show'])
                ->withTrashed()
                ->name('candidates.show');
            Route::post('/candidates/{candidate}/restore', [AdminCandidateController::class, 'restore'])
                ->withTrashed()
                ->name('candidates.restore');
            Route::delete('/candidates/{candidate}/force-delete', [AdminCandidateController::class, 'forceDelete'])
                ->withTrashed()
                ->name('candidates.force-delete');

            Route::resource('elections', AdminElectionController::class)->except(['show']);
            Route::resource('positions', AdminPositionController::class)->except(['show']);
            Route::resource('political-parties', AdminPoliticalPartyController::class)->except(['show']);

            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/users/{user}/deactivate', [AdminUserController::class, 'deactivate'])->name('users.deactivate');
            Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

            Route::get('/registration-approvals', [AdminRegistrationApprovalController::class, 'index'])
                ->name('registrations.index');
            Route::post('/registration-approvals/{user}/approve', [AdminRegistrationApprovalController::class, 'approve'])
                ->name('registrations.approve');
            Route::post('/registration-approvals/{user}/reject', [AdminRegistrationApprovalController::class, 'reject'])
                ->name('registrations.reject');

            Route::get('/deletion-requests', [AdminDeletionRequestController::class, 'index'])
                ->name('deletion-requests.index');
            Route::get('/deletion-requests/{deletionRequest}', [AdminDeletionRequestController::class, 'show'])
                ->name('deletion-requests.show');
            Route::post('/deletion-requests/{deletionRequest}/approve', [AdminDeletionRequestController::class, 'approve'])
                ->name('deletion-requests.approve');
            Route::post('/deletion-requests/{deletionRequest}/reject', [AdminDeletionRequestController::class, 'reject'])
                ->name('deletion-requests.reject');

            Route::get('/activity-logs', AdminActivityLogController::class)->name('activity-logs.index');

            Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
        });
});
