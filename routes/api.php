<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Route สำหรับ Leaderboard (กระดานคนดี) ---
Route::get('/leaderboard', [ItemController::class, 'leaderboard']);


// --- Route สำหรับรายการสิ่งของ (Items) ---
Route::apiResource('items', ItemController::class);

// Route พิเศษสำหรับปิดเคส (เปลี่ยนสถานะเป็น RETURNED)
Route::put('/items/{id}/resolve', [ItemController::class, 'resolve']);


// --- Route สำหรับคอมเมนต์ (Comments) ---
Route::post('/comments', [CommentController::class, 'store']);
Route::put('/comments/{id}', [CommentController::class, 'update']);
Route::delete('/comments/{id}', [CommentController::class, 'destroy']);