<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DischargeController;
use App\Http\Controllers\LookupMasterController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomChangeController;
use App\Http\Controllers\TvController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    Route::post('password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::middleware('permission:tv.view')->group(function (): void {
        Route::get('tv/{board?}', TvController::class)->name('tv');
    });

    Route::middleware('permission:admissions.create')->group(function (): void {
        Route::get('admissions/create', [AdmissionController::class, 'create'])->name('admissions.create');
        Route::post('admissions', [AdmissionController::class, 'store'])->name('admissions.store');
    });

    Route::middleware('permission:admissions.view')->group(function (): void {
        Route::get('admissions/list', [AdmissionController::class, 'index'])->name('admissions.index');
        Route::get('admissions/{admission}', [AdmissionController::class, 'show'])->name('admissions.show');
        Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('patients/search', [PatientController::class, 'search'])->name('patients.search');
        Route::get('discharges', [DischargeController::class, 'index'])->name('discharges.index');
    });

    Route::middleware('permission:admissions.update')->group(function (): void {
        Route::get('admissions/{admission}/edit', [AdmissionController::class, 'edit'])->name('admissions.edit');
        Route::put('admissions/{admission}', [AdmissionController::class, 'update'])->name('admissions.update');
    });

    Route::middleware('permission:discharge.initiate')->group(function (): void {
        Route::post('admissions/{admission}/discharge', [DischargeController::class, 'initiate'])->name('admissions.discharge');
        Route::post('admissions/{admission}/discharge/cancel', [DischargeController::class, 'cancel'])->name('admissions.discharge.cancel');
    });

    Route::post('admissions/{admission}/steps', [DischargeController::class, 'step'])->name('admissions.steps');

    Route::middleware('permission:rooms.change')->group(function (): void {
        Route::post('admissions/{admission}/room', [RoomChangeController::class, 'store'])->name('admissions.room');
    });

    Route::middleware('permission:reports.view')->group(function (): void {
        Route::get('reports/admissions', [ReportController::class, 'admissions'])->name('reports.admissions');
        Route::get('reports/discharges', [ReportController::class, 'discharges'])->name('reports.discharges');
        Route::get('reports/admissions/export', [ReportController::class, 'exportAdmissions'])->name('reports.admissions.export');
        Route::get('reports/admissions/pdf', [ReportController::class, 'exportAdmissionsPdf'])->name('reports.admissions.pdf');
        Route::get('reports/discharges/export', [ReportController::class, 'exportDischarges'])->name('reports.discharges.export');
        Route::get('reports/discharges/pdf', [ReportController::class, 'exportDischargesPdf'])->name('reports.discharges.pdf');
    });

    Route::middleware('permission:users.manage')->group(function (): void {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::put('roles/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update');
        Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
        Route::post('permissions', [RoleController::class, 'storePermission'])->name('permissions.store');
    });

    Route::middleware('permission:masters.manage')->group(function (): void {
        Route::get('masters', fn () => redirect('/masters/wards'))->name('masters.index');

        Route::get('masters/{resource}', [MasterDataController::class, 'index'])
            ->whereIn('resource', ['wards', 'beds', 'departments', 'specialities', 'consultants', 'payment-modes', 'marketing-persons'])
            ->name('masters.resource');

        Route::post('masters/{resource}', [MasterDataController::class, 'store'])
            ->whereIn('resource', ['wards', 'beds', 'departments', 'specialities', 'consultants', 'payment-modes', 'marketing-persons']);

        Route::put('masters/{resource}/{id}', [MasterDataController::class, 'update'])
            ->whereIn('resource', ['wards', 'beds', 'departments', 'specialities', 'consultants', 'payment-modes', 'marketing-persons'])
            ->whereNumber('id');

        Route::delete('masters/{resource}/{id}', [MasterDataController::class, 'hide'])
            ->whereIn('resource', ['wards', 'beds', 'departments', 'specialities', 'consultants', 'payment-modes', 'marketing-persons'])
            ->whereNumber('id');

        Route::post('masters/{resource}/{id}/restore', [MasterDataController::class, 'restore'])
            ->whereIn('resource', ['wards', 'beds', 'departments', 'specialities', 'consultants', 'payment-modes', 'marketing-persons'])
            ->whereNumber('id');

        Route::get('masters/lookups', [LookupMasterController::class, 'index'])->name('masters.lookups');
        Route::post('masters/lookups/{resource}', [LookupMasterController::class, 'store'])
            ->whereIn('resource', ['patient-types', 'price-lists', 'case-types', 'admission-sources', 'referral-sources', 'patient-statuses', 'bed-types', 'pharmacy-pay-types', 'identifier-types']);
        Route::put('masters/lookups/{resource}/{id}', [LookupMasterController::class, 'update'])
            ->whereIn('resource', ['patient-types', 'price-lists', 'case-types', 'admission-sources', 'referral-sources', 'patient-statuses', 'bed-types', 'pharmacy-pay-types', 'identifier-types'])
            ->whereNumber('id');
        Route::delete('masters/lookups/{resource}/{id}', [LookupMasterController::class, 'hide'])
            ->whereIn('resource', ['patient-types', 'price-lists', 'case-types', 'admission-sources', 'referral-sources', 'patient-statuses', 'bed-types', 'pharmacy-pay-types', 'identifier-types'])
            ->whereNumber('id');
        Route::post('masters/lookups/{resource}/{id}/restore', [LookupMasterController::class, 'restore'])
            ->whereIn('resource', ['patient-types', 'price-lists', 'case-types', 'admission-sources', 'referral-sources', 'patient-statuses', 'bed-types', 'pharmacy-pay-types', 'identifier-types'])
            ->whereNumber('id');
    });

    Route::middleware('permission:audit.view')->group(function (): void {
        Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
    });
});
