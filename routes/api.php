<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\FeedController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ... (use ต่างๆ ด้านบนคงเดิม)

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// บันทึกรายจ่าย (ย้ายออกมาไว้นอก Middleware ชั่วคราวเพื่อ Test)
Route::any('/transactions', [TransactionController::class, 'store']);

// ดูหน้า Feed (ย้ายออกมาไว้นอก Middleware ชั่วคราวเพื่อ Test)
Route::get('/feed', [FeedController::class, 'index']);
