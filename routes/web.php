<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AccountsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Quarter1Controller;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════════════════════════════════════════
//  AUTH — Single login URL for all roles
//  URL: /login  →  auto-redirects based on role after login
// ══════════════════════════════════════════════════════════════════════════════
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');


// ══════════════════════════════════════════════════════════════════════════════
//  ADMIN PANEL
//  Prefix: /admin  |  Middleware: auth + role:admin
// ══════════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ── User Management ───────────────────────────────────────────────────────
    Route::get('/users',                 [AdminController::class, 'users'])->name('users');
    Route::get('/users/create',          [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',                [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit',     [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',          [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',       [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('users.toggle');

    // ── Client Management (CRUD) ──────────────────────────────────────────────
    Route::resource('clients', ClientController::class)->names([
        'index'   => 'clients.index',
        'create'  => 'clients.create',
        'store'   => 'clients.store',
        'show'    => 'clients.show',
        'edit'    => 'clients.edit',
        'update'  => 'clients.update',
        'destroy' => 'clients.destroy',
    ]);
    // ── Add inside admin middleware group (alongside clients resource) ────────────
    Route::resource('categories', CategoryController::class)->names([
        'index'   => 'categories.index',
        'create'  => 'categories.create',
        'store'   => 'categories.store',
        'edit'    => 'categories.edit',
        'update'  => 'categories.update',
        'destroy' => 'categories.destroy',
    ])->except(['show']);

    Route::resource('quarter1', Quarter1Controller::class);

    // ── Activity Log ──────────────────────────────────────────────────────────
    Route::get('/activity', [AdminController::class, 'activity'])->name('activity');
});


// ══════════════════════════════════════════════════════════════════════════════
//  HR PANEL
//  Prefix: /hr  |  Middleware: auth + role:hr,admin
// ══════════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:hr,admin'])
    ->prefix('hr')
    ->name('hr.')
    ->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'hr'])->name('dashboard');
});


// ══════════════════════════════════════════════════════════════════════════════
//  ACCOUNTS PANEL
//  Prefix: /accounts  |  Middleware: auth + role:accounts,admin
// ══════════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:accounts,admin'])
    ->prefix('accounts')
    ->name('accounts.')
    ->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'accounts'])->name('dashboard');

    // ── FY 2026–27 Section ────────────────────────────────────────────────────
    Route::get('/target',    [AccountsController::class, 'target'])->name('target');
    Route::get('/kpi-sheet', [AccountsController::class, 'kpiSheet'])->name('kpi_sheet');
    Route::get('/kpi-doc',   [AccountsController::class, 'kpiDoc'])->name('kpi_doc');
    Route::get('/checklist', [AccountsController::class, 'checklist'])->name('checklist');

    
    // ✅ NEW: Update Actuals — Rajesh selects employee and updates their actuals
    Route::get('/quarter1',  [AccountsController::class, 'showActuals'])->name('quarter1');
    Route::post('/actuals/save',   [AccountsController::class, 'saveActuals'])->name('actuals.save');

    
});


// ══════════════════════════════════════════════════════════════════════════════
//  EMPLOYEE PANEL
//  Prefix: /employee  |  Middleware: auth + role:employee,admin
// ══════════════════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'role:employee,admin'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'employee'])->name('dashboard');
        
    // ── FY 2026–27 Section ────────────────────────────────────────────────────
    Route::get('/quarter1',    [EmployeeController::class, 'quarter1'])->name('quarter1');
    Route::get('/kpi-sheet', [EmployeeController::class, 'kpiSheet'])->name('kpi_sheet');
    Route::get('/kpi-doc',   [EmployeeController::class, 'kpiDoc'])->name('kpi_doc');
    Route::get('/checklist', [EmployeeController::class, 'checklist'])->name('checklist');
    
});


// ══════════════════════════════════════════════════════════════════════════════
//  PROFILE — All authenticated roles
//  No prefix  |  Middleware: auth only
// ══════════════════════════════════════════════════════════════════════════════
Route::middleware(['auth'])->group(function () {

    // ── View & Update Profile ─────────────────────────────────────────────────
    Route::get('/profile',           [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile',           [ProfileController::class, 'update'])->name('profile.update');

    // ── Change Password ───────────────────────────────────────────────────────
    Route::put('/profile/password',  [ProfileController::class, 'changePassword'])->name('profile.password');
});







// ══════════════════════════════════════════════════════════════════════════════
//  ROOT — Redirect to login
// ══════════════════════════════════════════════════════════════════════════════
Route::get('/', fn () => redirect()->route('login'));