<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\ProgramController;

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

// Route untuk halaman utama (Beranda)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Language Switcher Route
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id', 'ja'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Grup route untuk halaman frontend lainnya
Route::prefix('/')->name('')->group(function () {
    Route::get('tentang-kami', [AboutController::class, 'index'])->name('about');
    Route::view('tim-kami', 'frontend.team')->name('team.index');
    
    // Fix: Rename to match view 'gallery.index'
    Route::get('galeri', [GalleryController::class, 'index'])->name('gallery.index');
    
    // Fix: Rename to match view 'blog.index'
    Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
    
    // Fix: Rename to match view 'contact.show'
    Route::get('kontak', [ContactController::class, 'index'])->name('contact.show');
    Route::post('kontak', [ContactController::class, 'store'])->name('contact.store');

    // Fix: Add missing program index route
    Route::get('program', [ProgramController::class, 'index'])->name('program.index');
    // Route untuk halaman detail program (dinamis berdasarkan slug)
    Route::get('program/{slug}', [ProgramController::class, 'show'])->name('programs.show');
    
    // Route untuk halaman detail blog (dinamis berdasarkan slug)
    Route::get('blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
});


