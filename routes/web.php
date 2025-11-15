<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserControl;

use App\Http\Controllers\Landlord\RoomController;
use App\Http\Controllers\Student\RoomController as StudentRoomController;

use App\Http\Controllers\CommentController;

use App\Http\Controllers\Student\SettingsController as StudentSettingsController;
use App\Http\Controllers\Landlord\SettingsController as LandlordSettingsController;

use App\Http\Controllers\Student\MessageController;   
use App\Http\Controllers\Landlord\MessageController as LandlordMessageController;


// ----------------- Public Routes -----------------

Route::get('/forgot-password', fn() => view('forgot-password'))->name('forgot-password');

Route::get('/', fn() => view('login'))->name('login');

// Registration Routes
Route::get('/register/choice', fn() => view('register-choice'))->name('register.choice');
Route::get('/register/{role}', [UserControl::class, 'showRegisterForm'])->name('register');
Route::post('/register', [UserControl::class, 'register'])->name('register.submit');

// Login
Route::post('/login', [UserControl::class, 'login'])->name('login.submit');


// ----------------- Protected Routes -----------------
Route::middleware('auth')->group(function () {

    // ----------------- Student -----------------
    Route::get('/dashboard/student', [StudentRoomController::class, 'dashboard'])
        ->name('student.dashboard');

    Route::get('/student/solo', [StudentRoomController::class, 'solo'])->name('student.solo');
    Route::get('/student/duo', [StudentRoomController::class, 'duo'])->name('student.duo');
    Route::get('/student/squad', [StudentRoomController::class, 'squad'])->name('student.squad');
    Route::get('/student/alltype', [StudentRoomController::class, 'alltype'])->name('student.alltype');

    Route::get('/student/room/{room}', [StudentRoomController::class, 'show'])
        ->name('student.room.show');


    // ----------------- Student → Landlord Chat -----------------
    Route::get('/student/message/{landlord}', 
        [MessageController::class, 'landlord']
    )->name('student.message.landlord');

    Route::post('/student/message/{landlord}', 
        [MessageController::class, 'send']
    )->name('student.message.send');


    // ----------------- Landlord -----------------
    Route::get('/dashboard/landlord', fn() => view('landlord.dashboard'))
        ->name('landlord.dashboard');

    Route::get('/landlord/solo', [RoomController::class, 'indexSolo'])->name('landlord.solo');
    Route::get('/landlord/duo', [RoomController::class, 'indexDuo'])->name('landlord.duo');
    Route::get('/landlord/squad', [RoomController::class, 'indexSquad'])->name('landlord.squad');
    Route::get('/landlord/alltype', [RoomController::class, 'indexAllType'])->name('landlord.alltype');
    Route::get('/landlord/room/{room}', [RoomController::class, 'show'])->name('landlord.room.show');

    // Room CRUD
    Route::get('/landlord/rooms/create', [RoomController::class, 'create'])->name('landlord.room.create');
    Route::post('/landlord/rooms', [RoomController::class, 'store'])->name('landlord.room.store');
    Route::get('/landlord/rooms/{id}/edit', [RoomController::class, 'edit'])->name('landlord.room.edit');
    Route::put('/landlord/rooms/{id}', [RoomController::class, 'update'])->name('landlord.room.update');
    Route::delete('/landlord/rooms/{id}', [RoomController::class, 'destroy'])->name('landlord.room.destroy');


    // ----------------- Landlord → Student Chat -----------------
    Route::get('/landlord/message/{student}',
        [LandlordMessageController::class, 'student']
    )->name('landlord.message.student');

    Route::post('/landlord/message/{student}',
        [LandlordMessageController::class, 'send']
    )->name('landlord.message.send');


    // ----------------- Comments -----------------
    Route::post('/rooms/{room}/comments', [CommentController::class, 'store'])->name('rooms.comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');


    // ----------------- Logout -----------------
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});


// ----------------- Settings -----------------
Route::get('/student/settings', [StudentSettingsController::class, 'index'])
    ->name('student.settings');
Route::post('/student/settings', [StudentSettingsController::class, 'update'])
    ->name('student.settings.update');

Route::get('/landlord/settings', [LandlordSettingsController::class, 'index'])
    ->name('landlord.settings');
Route::post('/landlord/settings', [LandlordSettingsController::class, 'update'])
    ->name('landlord.settings.update');
