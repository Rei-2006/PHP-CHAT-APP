<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Only logged-in users can use the chat
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Notifications (AJAX)
    Route::get('/notifications', [NotificationController::class, 'poll'])->name('notifications.poll');

    // Profiles
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profile.show');

    // Groups
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::post('/groups/{group}/members', [GroupController::class, 'addMember'])->name('groups.members.add');
    Route::delete('/groups/{group}/members/{user}', [GroupController::class, 'removeMember'])->name('groups.members.remove');
    Route::post('/groups/{group}/leave', [GroupController::class, 'leave'])->name('groups.leave');

    // Group messages (AJAX)
    Route::get('/groups/{group}/messages', [GroupMessageController::class, 'index'])->name('groups.messages.index');
    Route::post('/groups/{group}/messages', [GroupMessageController::class, 'store'])->name('groups.messages.store');
    Route::delete('/groups/{group}/messages/{message}', [GroupMessageController::class, 'destroy'])->name('groups.messages.destroy');

    // 1-to-1 chat
    Route::post('/chats/with/{user}', [ChatController::class, 'start'])->name('chats.start');
    Route::get('/chats/{conversation}', [ChatController::class, 'show'])->name('chats.show');
    Route::get('/chats/{conversation}/messages', [ChatController::class, 'index'])->name('chats.messages.index');
    Route::post('/chats/{conversation}/messages', [ChatController::class, 'store'])->name('chats.messages.store');
    Route::delete('/chats/{conversation}/messages/{chatMessage}', [ChatController::class, 'destroy'])->name('chats.messages.destroy');
});
