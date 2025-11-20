<?php


use Illuminate\Support\Facades\Http;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AnggotaRegisterController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\AnggotaExportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Models\Menu;


use Illuminate\Http\Request;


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

Route::get('/', function () {
    $menu = Menu::with('children')->orderBy('position')->get();
    return view('welcome', compact('menu'));
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/anggota/{id}/cetak', [DashboardController::class, 'cetakKartu'])
     ->name('anggota.cetak')
     ->middleware('auth');


});

Route::get('/anggota/export', [AnggotaExportController::class, 'export'])
     ->name('anggota.export');


Route::get('/api/wilayah/{type}/{id?}', function ($type, $id = null) {
    $base = 'https://wilayah.id/api/';
    $url = match ($type) {
        'provinsi' => $base . 'provinces.json',
        'kabupaten' => $base . "regencies/{$id}.json",
        'kecamatan' => $base . "districts/{$id}.json",
        'kelurahan' => $base . "villages/{$id}.json",
        default => abort(404),
    };

    try {
        $response = Http::withoutVerifying()->get($url);
        return $response->json();
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get('/p/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/berita/', [PageController::class, 'index'])->name('page.index');

Route::get('/register-anggota', [AnggotaRegisterController::class, 'create'])->name('anggota.create');
Route::post('/register-anggota', [AnggotaRegisterController::class, 'store'])->name('anggota.store');
Route::get('/register-success', function () {return view('auth.register-success');})->name('register.success');


Route::middleware('auth')->group(function () {

    // Halaman admin
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->middleware('role:admin')->name('admin.dashboard');
	
	// Halaman Data Anggota
    Route::get('/admin/anggota', [App\Http\Controllers\Admin\AnggotaController::class, 'index'])
    ->name('admin.anggota');
	
	Route::get('/admin/anggota/{id}/detail', [AnggotaController::class, 'detail']);

    Route::post('/anggota/bulk-status', [AnggotaController::class, 'bulkStatus'])
    ->name('admin.anggota.bulkStatus');

    // routes/web.php
    Route::get('/admin/anggota/data', [App\Http\Controllers\Admin\AnggotaController::class, 'data'])
    ->middleware('auth')
    ->name('admin.anggota.data');


    Route::get('/admin/galeri', fn() => view('admin.galeri'))->name('admin.galeri');
    Route::get('/admin/pengumuman', fn() => view('admin.pengumuman'))->name('admin.pengumuman');
    Route::get('/admin/password', fn() => view('admin.password'))->name('admin.password');


	Route::resource('/admin/post', PostController::class)->middleware('auth');
	Route::resource('/admin/menu', MenuController::class)->middleware('auth');

    Route::post('/upload-image', [PostController::class, 'uploadImage'])->name('upload.image');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
	
	



});

Route::get('/upload', function () {
    return view('upload');
});

Route::post('/upload', function (Request $request) {
    $request->validate([
        'file' => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
    ]);

    $file = $request->file('file');
    $path = $file->store('uploads', 'public');

    return back()->with('success', 'File berhasil diupload!')->with('path', $path);
});
require __DIR__.'/auth.php';
