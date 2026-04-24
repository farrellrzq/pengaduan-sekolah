<?php

use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->name('admin.login.post');

    Route::get('/chat/messages',[ChatController::class,'messages']);
Route::post('/chat/send',[ChatController::class,'send']);

Route::get('/admin/chat',[ChatController::class,'adminChat']);
Route::post('/admin/chat/reply',[ChatController::class,'reply']);

Route::get('/admin/chat/messages/{nis}',
[ChatController::class,'getAdminMessages']);

Route::get('/admin/history/pdf',
[ExportController::class,'exportHistoryPdf']);


/*
|--------------------------------------------------------------------------
| SISWA - LAPORAN
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});
Route::get('/form', [ReportController::class, 'create']); // form laporan
// HARUS LOGIN
Route::middleware(['auth'])->group(function () {

    Route::post('/lapor', [ReportController::class, 'store'])
        ->name('lapor');

    Route::get('/cek-laporan', function(){
        return view('siswa.cek_form');
    });

    Route::match(['get','post'], '/cek-laporan/hasil', [ReportController::class,'cek'])
    ->name('cek.laporan');

});

Route::get('/forgot-password', [AuthController::class, 'showForgot']);
Route::post('/forgot-password', [AuthController::class, 'forgot']);

// admin
Route::middleware(['admin'])->group(function () {

    Route::get('/admin/dashboard', [ReportController::class,'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/laporan', [ReportController::class, 'adminIndex'])->name('admin.laporan');
    Route::post('/admin/laporan/{id}', [ReportController::class, 'updateStatus'])->name('admin.laporan.update');
    Route::get('/admin/history', [ReportController::class, 'history'])
        ->name('admin.history');

    Route::get('/admin/kategori', [AdminKategoriController::class,'index']) ->name('admin.kategori');
    Route::post('/admin/kategori', [AdminKategoriController::class,'store']);
    Route::post('/admin/kategori/{id}', [AdminKategoriController::class,'update']);
    Route::delete('/admin/kategori/{id}', [AdminKategoriController::class,'destroy']);

});
