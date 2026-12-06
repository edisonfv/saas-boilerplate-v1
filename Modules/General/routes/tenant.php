<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\General\Http\Controllers\Auth\AuthenticatedSessionController;
use Modules\General\Http\Controllers\Auth\ConfirmablePasswordController;
use Modules\General\Http\Controllers\Auth\EmailVerificationNotificationController;
use Modules\General\Http\Controllers\Auth\EmailVerificationPromptController;
use Modules\General\Http\Controllers\Auth\ImpersonationController;
use Modules\General\Http\Controllers\Auth\InvitationController;
use Modules\General\Http\Controllers\Auth\NewPasswordController;
use Modules\General\Http\Controllers\Auth\PasswordResetLinkController;
use Modules\General\Http\Controllers\Auth\TwoFactorChallengeController;
use Modules\General\Http\Controllers\Auth\VerifyEmailController;
use Modules\General\Http\Controllers\DashboardController;
use Modules\General\Http\Controllers\RoleController;
use Modules\General\Http\Controllers\Settings\BillingController;
use Modules\General\Http\Controllers\Settings\ProfileController;
use Modules\General\Http\Controllers\Settings\ProfilePhotoController;
use Modules\General\Http\Controllers\Settings\SecurityController;
use Modules\General\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| General Module Routes (Tenant)
|--------------------------------------------------------------------------
|
| Login, dashboard, user management and role management — the baseline
| every tenant has regardless of plan. Registered by
| Modules/General/app/Providers/RouteServiceProvider.php, already wired
| with the tenancy middleware (InitializeTenancyByDomain,
| PreventAccessFromCentralDomains) by the customized nwidart stub.
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('tenant.login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'create'])->name('tenant.two-factor.login');
    Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('tenant.two-factor.login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('tenant.password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('tenant.password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('tenant.password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('tenant.password.store');

    // Invited users set their password (see App\Services\TenantUserInvitations).
    Route::get('/invitation/{token}', [InvitationController::class, 'create'])->name('tenant.invitation.accept');
    Route::post('/invitation', [InvitationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('tenant.invitation.store');
});

// One-time token issued by central staff (see TenantImpersonationController).
Route::get('/impersonate/{token}', [ImpersonationController::class, 'start'])
    ->middleware('throttle:10,1')
    ->name('tenant.impersonation.start');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('tenant.logout');
    Route::post('/impersonate/leave', [ImpersonationController::class, 'leave'])->name('tenant.impersonation.leave');

    Route::get('/verify-email', EmailVerificationPromptController::class)->name('tenant.verification.notice');
    Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('tenant.verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('tenant.verification.send');

    Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])->name('tenant.password.confirm');
    Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store'])->middleware('throttle:6,1');

    Route::middleware(['verified:tenant.verification.notice', 'tenant.active'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('tenant.dashboard');

        Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('tenant.profile.edit');
        Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('tenant.profile.update');
        Route::post('/settings/profile/photo', [ProfilePhotoController::class, 'update'])
            ->middleware('throttle:10,1')
            ->name('tenant.profile.photo.update');
        Route::delete('/settings/profile/photo', [ProfilePhotoController::class, 'destroy'])->name('tenant.profile.photo.destroy');
        Route::put('/settings/password', [ProfileController::class, 'updatePassword'])
            ->middleware('throttle:6,1')
            ->name('tenant.profile.password');

        // The user's own two-factor settings show secrets: fresh password required.
        Route::middleware('password.confirm:tenant.password.confirm')->prefix('settings')->group(function () {
            Route::get('/security', [SecurityController::class, 'edit'])->name('tenant.security.edit');
            Route::post('/two-factor', [SecurityController::class, 'enable'])->name('tenant.two-factor.enable');
            Route::post('/two-factor/confirm', [SecurityController::class, 'confirm'])->name('tenant.two-factor.confirm');
            Route::delete('/two-factor', [SecurityController::class, 'disable'])->name('tenant.two-factor.disable');
            Route::post('/two-factor/recovery-codes', [SecurityController::class, 'regenerateRecoveryCodes'])->name('tenant.two-factor.recovery-codes');
        });

        Route::middleware('permission:tenant.users.create')->group(function () {
            Route::get('/users/create', [UserController::class, 'create'])->name('tenant.users.create');
            Route::post('/users', [UserController::class, 'store'])->name('tenant.users.store');
            Route::post('/users/{user}/invitation', [UserController::class, 'resendInvitation'])
                ->can('resendInvitation', 'user')
                ->middleware('throttle:6,1')
                ->name('tenant.users.invitation');
        });

        Route::middleware('permission:tenant.users.view')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('tenant.users.index');
        });

        Route::middleware('permission:tenant.users.update')->group(function () {
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('tenant.users.edit');
            Route::patch('/users/{user}', [UserController::class, 'update'])->name('tenant.users.update');
        });

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:tenant.users.delete')
            ->can('delete', 'user')
            ->name('tenant.users.destroy');

        Route::middleware('permission:tenant.roles.create')->group(function () {
            Route::get('/roles/create', [RoleController::class, 'create'])->name('tenant.roles.create');
            Route::post('/roles', [RoleController::class, 'store'])->name('tenant.roles.store');
        });

        Route::middleware('permission:tenant.roles.view')->group(function () {
            Route::get('/roles', [RoleController::class, 'index'])->name('tenant.roles.index');
        });

        Route::middleware('permission:tenant.roles.update')->group(function () {
            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('tenant.roles.edit');
            Route::patch('/roles/{role}', [RoleController::class, 'update'])->name('tenant.roles.update');
        });

        Route::middleware('permission:tenant.roles.delete')->group(function () {
            Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('tenant.roles.destroy');
        });

        Route::get('/settings/billing', [BillingController::class, 'show'])
            ->middleware('permission:tenant.billing.view')
            ->name('tenant.billing.show');

        Route::middleware('permission:tenant.billing.update')->prefix('settings/billing')->group(function () {
            Route::post('/addons', [BillingController::class, 'store'])->name('tenant.billing.addons.store');
            Route::delete('/addon-requests/{purchase}', [BillingController::class, 'withdraw'])->name('tenant.billing.addons.withdraw');
            Route::delete('/addons/{addon}', [BillingController::class, 'cancel'])->name('tenant.billing.addons.cancel');
        });
    });
});
