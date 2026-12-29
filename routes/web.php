<?php
use App\Http\Controllers\{AuthController as Auth, PhotoController as Photo, PageController as Page, OrderController as Order};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'auth')->name('login');
    Route::post('/login', [Auth::class, 'login']);
    Route::post('/register', [Auth::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::get('/home', fn () => redirect(auth()->user()->role === 'penjual' ? '/penjual' : '/pembeli'));
    Route::get('/state', [Page::class, 'state']);
    Route::post('/logout', [Auth::class, 'logout']);
    Route::middleware('role:pembeli')->group(function () {
        Route::get('/pembeli', [Page::class, 'pembeli']);
        Route::post('/beli/{photo}', [Order::class, 'create']);
        Route::post('/simulator/{order}', [Order::class, 'simulate']);
        Route::get('/unduh/{photo}', [Order::class, 'download'])->middleware('signed')->name('unduh');
    });
    Route::middleware('role:penjual')->group(function () {
        Route::get('/penjual', [Page::class, 'penjual']);
        Route::post('/foto', [Photo::class, 'store']);
        Route::put('/foto/{photo}', [Photo::class, 'update']);
        Route::delete('/foto/{photo}', [Photo::class, 'destroy']);
        Route::post('/lacak', [Photo::class, 'trace']);
    });
});
Route::post('/qris/callback', [Order::class, 'callback']);
