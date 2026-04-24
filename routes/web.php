<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProspectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('leads.index');
    }
    return view('landing');
})->name('home');

// Public auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware(['auth', 'active'])->group(function () {

    // Dashboard / Leads index for all roles
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');

    // My Commissions - all authenticated users
    Route::get('/mis-comisiones', [CommissionController::class, 'index'])->name('commissions.index');

    // Junior only - create leads (must be before /leads/{lead})
    Route::middleware('role:junior')->group(function () {
        Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
        Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
    });

    // Prospects - Junior and Admin (NOT Closer/Senior)
    Route::middleware('role:junior,admin')->group(function () {
        Route::get('/prospects', [ProspectController::class, 'index'])->name('prospects.index');
        Route::post('/prospects/import', [ProspectController::class, 'import'])->name('prospects.import');
        Route::patch('/prospects/{prospect}/status', [ProspectController::class, 'updateStatus'])->name('prospects.updateStatus');
        Route::post('/prospects/{prospect}/convert', [ProspectController::class, 'convert'])->name('prospects.convert');
        Route::delete('/prospects/{prospect}', [ProspectController::class, 'destroy'])->name('prospects.destroy');
        Route::post('/prospects/delete-batch', [ProspectController::class, 'destroyBatch'])->name('prospects.destroyBatch');
    });

    // Lead show - all roles
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');

    // Notes - all authenticated users can create
    Route::post('/leads/{lead}/notes', [NoteController::class, 'store'])->name('leads.notes.store');

    // Document download - all authenticated users with access
    Route::get('/documents/{event}/download', [DocumentController::class, 'download'])->name('documents.download');

    // Senior and Admin - manage leads
    Route::middleware('role:senior,admin')->group(function () {
        Route::post('/leads/{lead}/accept', [LeadController::class, 'accept'])->name('leads.accept');
        Route::post('/leads/{lead}/cancel', [LeadController::class, 'cancel'])->name('leads.cancel');
        Route::patch('/leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.updateStatus');
        Route::post('/leads/{lead}/documents', [DocumentController::class, 'store'])->name('leads.documents.store');
        Route::delete('/documents/{event}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    });

    // Admin only
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::post('/users/{user}/approve', [AdminController::class, 'approve'])->name('admin.users.approve');
        Route::post('/users/{user}/deactivate', [AdminController::class, 'deactivate'])->name('admin.users.deactivate');
        Route::post('/leads/{lead}/reassign', [AdminController::class, 'reassign'])->name('admin.leads.reassign');
        Route::get('/leads/{lead}/edit', [AdminController::class, 'editLead'])->name('admin.leads.edit');
        Route::put('/leads/{lead}', [AdminController::class, 'updateLead'])->name('admin.leads.update');
        Route::delete('/leads/{lead}', [AdminController::class, 'destroyLead'])->name('admin.leads.destroy');
        Route::get('/events', [AdminController::class, 'events'])->name('admin.events');

        // Commission management
        Route::get('/commission-settings', [AdminController::class, 'commissionSettings'])->name('admin.commission-settings');
        Route::post('/commission-settings', [AdminController::class, 'updateCommissionSettings'])->name('admin.commission-settings.update');
        Route::get('/commissions', [AdminController::class, 'commissions'])->name('admin.commissions');
        Route::post('/commissions/{commission}/approve', [AdminController::class, 'approveCommission'])->name('admin.commissions.approve');
        Route::post('/commissions/{commission}/pay', [AdminController::class, 'payCommission'])->name('admin.commissions.pay');
        Route::post('/commissions/{commission}/cancel', [AdminController::class, 'cancelCommission'])->name('admin.commissions.cancel');
        Route::post('/commissions/bulk-pay', [AdminController::class, 'bulkPayCommissions'])->name('admin.commissions.bulk-pay');
    });
});
