<?php

use App\Http\Controllers\AdminScannerAccessController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizerCheckinController;
use App\Http\Controllers\OrganizerEventController;
use App\Http\Controllers\OrganizerReportController;
use App\Http\Controllers\OrganizerScannerActivationController;
use App\Http\Controllers\ParticipantRegistrationController;
use App\Http\Controllers\ParticipantTicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCategoryController;
use App\Http\Controllers\PublicEventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicEventController::class, 'home'])->name('home');
Route::get('/events', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [PublicEventController::class, 'show'])->name('events.show');
Route::get('/categories', [PublicCategoryController::class, 'index'])->name('categories.index');
Route::view('/about', 'public.about')->name('about');
Route::view('/contact', 'public.contact')->name('contact');

Route::get('/dashboard', [DashboardController::class, 'redirect'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified', 'role:participant'])->prefix('participant')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'participant'])->name('participant.dashboard');
    Route::get('/registrations', [ParticipantRegistrationController::class, 'index'])->name('participant.registrations.index');
    Route::post('/events/{event}/registrations', [ParticipantRegistrationController::class, 'store'])->name('participant.registrations.store');
    Route::delete('/registrations/{registration}', [ParticipantRegistrationController::class, 'destroy'])->name('participant.registrations.destroy');
    Route::get('/tickets', [ParticipantTicketController::class, 'index'])->name('participant.tickets.index');
    Route::get('/tickets/{ticket}', [ParticipantTicketController::class, 'show'])->name('participant.tickets.show');
    Route::get('/tickets/{ticket}/qr', [ParticipantTicketController::class, 'qr'])->name('participant.tickets.qr');
    Route::get('/tickets/{ticket}/pdf', [ParticipantTicketController::class, 'pdf'])->name('participant.tickets.pdf');
});

Route::middleware(['auth', 'verified', 'role:organizer,administrator'])->prefix('organizer')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'organizer'])->name('organizer.dashboard');
    Route::get('/scanner-access/activate/{token}', [OrganizerScannerActivationController::class, 'show'])->name('organizer.scanner-access.activate');
    Route::post('/scanner-access/activate/{token}', [OrganizerScannerActivationController::class, 'store'])->name('organizer.scanner-access.activate.store');
    Route::get('/reports', [OrganizerReportController::class, 'index'])->name('organizer.reports');
    Route::get('/reports/events/{event}/export', [OrganizerReportController::class, 'export'])->name('organizer.reports.export');
});

Route::middleware(['auth', 'verified', 'role:organizer,administrator'])->prefix('organizer')->group(function () {
    Route::resource('/events', OrganizerEventController::class)->names('organizer.events')->parameters(['events' => 'event']);
    Route::patch('/events/{event}/publication', [OrganizerEventController::class, 'togglePublication'])->name('organizer.events.publication');
    Route::get('/scanner', [OrganizerCheckinController::class, 'index'])->name('organizer.scanner');
    Route::get('/scanner/events/{event}', [OrganizerCheckinController::class, 'show'])->name('organizer.scanner.events.show');
    Route::post('/scanner/events/{event}/scan', [OrganizerCheckinController::class, 'scan'])->middleware('throttle:60,1')->name('organizer.scanner.scan');
    Route::post('/scanner/events/{event}/manual', [OrganizerCheckinController::class, 'manual'])->middleware('throttle:60,1')->name('organizer.scanner.manual');
    Route::get('/checkins', [OrganizerCheckinController::class, 'index'])->name('organizer.checkins');
});

Route::middleware(['auth', 'verified', 'role:administrator'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/scanner-access', [AdminScannerAccessController::class, 'index'])->name('admin.scanner-access.index');
    Route::post('/scanner-access', [AdminScannerAccessController::class, 'store'])->name('admin.scanner-access.store');
    Route::patch('/scanner-access/role', [AdminScannerAccessController::class, 'updateRole'])->name('admin.scanner-access.update-role');
    Route::delete('/scanner-access/{access}', [AdminScannerAccessController::class, 'destroy'])->name('admin.scanner-access.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/ticket/verify/{token}', function (string $token) {
    return response()->view('tickets.verify-placeholder', compact('token'));
})->name('tickets.verify');

require __DIR__.'/auth.php';
