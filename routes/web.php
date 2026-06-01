<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PasswordController;

// Language switch (public)
Route::get('lang/{lang}', [LanguageController::class, 'switch'])->name('lang.switch');

// Auth
Route::get('login',   [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login',  [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');
Route::get('/', fn() => redirect()->route('login'));

// Counselor
Route::prefix('counselor')->name('counselor.')->middleware(['auth', 'role:counselor'])->group(function () {

    Route::get('dashboard', [\App\Http\Controllers\Counselor\DashboardController::class, 'index'])->name('dashboard');

    // students
    Route::get('students/search-parents', [\App\Http\Controllers\Counselor\StudentController::class, 'searchParents'])->name('students.search-parents');
    Route::get('students/{student}/relations',  [\App\Http\Controllers\Counselor\StudentController::class, 'manageRelations'])->name('students.relations');
    Route::post('students/{student}/relations', [\App\Http\Controllers\Counselor\StudentController::class, 'updateRelations'])->name('students.relations.update');
    Route::resource('students', \App\Http\Controllers\Counselor\StudentController::class)->names('students');
    Route::post('students/{student}/relations/new-parent', [\App\Http\Controllers\Counselor\StudentController::class, 'storeNewParent'])->name('students.relations.store-new-parent');
    
    // cases
    Route::resource('cases', \App\Http\Controllers\Counselor\CaseController::class)->names('cases')->except(['edit', 'destroy']);
    Route::put('cases/{case}/status', [\App\Http\Controllers\Counselor\CaseController::class, 'update'])->name('cases.update');
    Route::post('cases/{case}/notes', [\App\Http\Controllers\Counselor\CaseController::class, 'addNote'])->name('cases.notes.store');
    
    // bullying reports
    Route::get('bullying', [\App\Http\Controllers\Counselor\BullyingController::class, 'index'])->name('bullying.index');
    Route::patch('bullying/{report}/status', [\App\Http\Controllers\Counselor\BullyingController::class, 'updateStatus'])->name('bullying.status');
});

// Parent
Route::prefix('parent')->name('parent.')->middleware(['auth', 'role:parent'])->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Parent\DashboardController::class, 'index'])->name('dashboard');
    Route::get('child', [\App\Http\Controllers\Parent\DashboardController::class, 'children'])->name('child.index');
    Route::get('child/{id}', [\App\Http\Controllers\Parent\DashboardController::class, 'showChild'])->name('child.show');
    Route::get('alerts', [\App\Http\Controllers\Parent\DashboardController::class, 'alerts'])->name('alerts');
});

// Student
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('mood/checkin', [\App\Http\Controllers\Student\MoodCheckinController::class, 'create'])->name('mood.checkin');
    Route::post('mood',        [\App\Http\Controllers\Student\MoodCheckinController::class, 'store'])->name('mood.store');
    Route::get('mood/history', [\App\Http\Controllers\Student\MoodCheckinController::class, 'history'])->name('mood.history');
    Route::get('bullying/create', [\App\Http\Controllers\Student\BullyingController::class, 'create'])->name('bullying.create');
    Route::post('bullying',       [\App\Http\Controllers\Student\BullyingController::class, 'store'])->name('bullying.store');
    Route::get('help/create', [\App\Http\Controllers\Student\HelpController::class, 'create'])->name('help.create');
    Route::post('help',       [\App\Http\Controllers\Student\HelpController::class, 'store'])->name('help.store');
    Route::get('chat',              [\App\Http\Controllers\Student\AiChatController::class, 'index'])->name('chat.index');
    Route::post('chat/send',        [\App\Http\Controllers\Student\AiChatController::class, 'send'])->name('chat.send');
    Route::post('chat/end-session', [\App\Http\Controllers\Student\AiChatController::class, 'endSession'])->name('chat.end');
    Route::get('games', [\App\Http\Controllers\Student\GameController::class, 'index'])->name('games.index');
    Route::get('games_kid', [\App\Http\Controllers\Student\GameController::class, 'index_kid'])->name('games.index_kid');

});

// Notifications (all roles)
Route::middleware(['auth'])->name('notifications.')->group(function () {
    Route::get('notifications',           [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
    Route::post('notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('read-all');
});

// Contact form (public)
Route::get('contact',  [ContactController::class, 'show'])->name('contact');
Route::post('contact', [ContactController::class, 'send'])->name('contact.send');

// Change password — all roles
Route::middleware('auth')->group(function () {
    Route::get('password/change',  [PasswordController::class, 'edit'])  ->name('password.edit');
    Route::put('password/change',  [PasswordController::class, 'update'])->name('password.update');
});