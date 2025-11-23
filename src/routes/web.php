<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// お問い合わせ関連
Route::get('/',[ContactController::class,'create']);
Route::post('/confirm',[ContactController::class,'confirm']);
Route::post('/thanks',[ContactController::class,'thanks']);

// 管理画面・検索・検索リセット・フォーム削除・ログアウト
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [ContactController::class, 'admin'])->name('admin');
    Route::get('/search', [ContactController::class, 'search'])->name('search');
    Route::get('/admin/reset', [ContactController::class, 'reset'])->name('admin.reset');
    Route::delete('/delete',[ContactController::class,'destroy'])->name('contacts.delete');
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
});

// ユーザ登録・ログイン
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// エクスポート
Route::get('/export', [ContactController::class, 'export'])->name('contacts.export');
