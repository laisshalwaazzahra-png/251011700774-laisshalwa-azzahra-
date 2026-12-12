<?php
use App\Http\Controllers\{AgendaController, AuthController, PublicController};
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class,'index'])->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class,'logout'])->name('logout');
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('agenda/export-pdf', [AgendaController::class,'pdf'])->name('agenda.pdf');
    Route::resource('agenda', AgendaController::class)->parameters(['agenda'=>'agenda']);
});
