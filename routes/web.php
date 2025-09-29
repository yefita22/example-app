<?php

use App\Http\Controllers\LinkVideoController;
use App\Http\Controllers\DataPostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('index');
// });


Route::get('/blogs', [BlogController::class,'index'])->name('blogs.index');

Route::get('/blogs/create', [BlogController::class,'create'])->name('blogs.create');
Route::post('/blogs', [BlogController::class,'store'])->name('blogs.store');

Route::get('/blogs/{id}/edit', [BlogController::class,'edit'])->name('blogs.edit');
Route::put('/blogs/{id}', [BlogController::class,'update'])->name('blogs.update');

Route::delete('/blogs/{id}', [BlogController::class,'destroy'])->name('blogs.destroy');

Route::get('/', [LinkVideoController::class, 'index'])->name('index');
Route::get('/', [DataPostController::class, 'index'])->name('index');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

// Route::get('/login', [LoginController::class, 'index'])->name('login');

Route::get('/user/ticket/{order:invoice_number}', [PageController::class, 'viewDetailTicket'])->name('view-detail-ticket');
Route::post('/user/payment/callback', [PaymentController::class, 'handleCallback'])->name('payment.callback');