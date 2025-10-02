<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Controllers
use App\Http\Controllers\Public\SuratSubmitController;
use App\Http\Controllers\Finance\SuratController as FSurat;
use App\Http\Controllers\Administrasi\SuratController as ADSurat;
use App\Http\Controllers\Akademik\SuratController as ASurat;
use App\Http\Controllers\Public\SuratPublicController;
use App\Http\Controllers\Admin\DashboardController as AdminDash;
use App\Http\Controllers\Admin\SuratController as AdminSurat;
use App\Http\Controllers\Public\TrackingController;
use App\Http\Controllers\MailActionController;
use App\Http\Controllers\DownloadLampiranController;

Route::get('/dl/surat/{file}', [DownloadLampiranController::class, 'show'])
    ->name('dl.surat.file')         
    ->middleware('signed');
Route::get('/mail-action/{surat}/{action}', [MailActionController::class, 'handle'])
    ->name('mail.action')
    ->middleware('signed'); 
    
Route::view('/', 'public.panduan')->name('home');
Route::view('/panduan', 'public.panduan')->name('public.panduan');
Route::get('/tracking/{kode}', [TrackingController::class, 'show'])
    ->name('public.tracking.show');
Route::get('/pengajuan/saya', [SuratPublicController::class, 'form'])->name('public.pengajuan.my.form');
Route::post('/pengajuan/saya', [SuratPublicController::class, 'indexByEmail'])->name('public.pengajuan.my.index');
Route::get('/pengajuan/detail/{kode}', [SuratPublicController::class, 'detail'])->name('public.pengajuan.detail');
Route::get('/pengajuan', fn() => view('public.pengajuan-step-1'))
    ->name('public.surat.step1');
Route::post('/pengajuan/step-1', function (Request $r) {
    $v = $r->validate([
        'first_name'  => 'required|max:60',
        'middle_name' => 'nullable|max:60',
        'last_name'   => 'required|max:60',
        'gender'      => 'required|in:Male,Female',
        'email'       => 'required|email:rfc|max:140',
    ]);
    session(['pengajuan.step1' => $v]);
    return to_route('public.surat.step2');
})->name('public.surat.step1.store');
Route::get('/pengajuan/upload', function () {
    abort_unless(session()->has('pengajuan.step1'), 302, 'Silakan isi data terlebih dahulu.');
    return view('public.pengajuan-step-2');
})->name('public.surat.step2');
Route::post('/pengajuan/submit', [SuratSubmitController::class, 'submit'])
    ->name('public.surat.submit');
Route::get('/pengajuan/sukses', fn() => view('public.pengajuan-success'))
    ->name('public.surat.success');

require __DIR__ . '/auth.php';

// Dashboard redirect berdasarkan role
Route::middleware('auth')->get('/dashboard', function () {
    $role = auth()->user()->role ?? null;
    return match ($role) {
        'ADMIN'         => to_route('admin.dashboard'),
        'FINANCE'       => to_route('finance.dashboard'),
        'ACADEMIC'      => to_route('akademik.dashboard'),
        'ADMINISTRASI'  => to_route('administrasi.dashboard'),
        default         => abort(403),
    };
})->name('dashboard');


Route::middleware(['auth', 'role:ADMIN'])
    ->prefix('admin')->as('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDash::class, 'index'])->name('dashboard');
        Route::get('/surat/{id}/download-zip',  [AdminSurat::class, 'downloadZip'])->name('surat.download.zip');
        Route::get('/surat/{id}/download-pdf',  [AdminSurat::class, 'downloadPdf'])->name('surat.download.pdf'); // opsional (butuh dompdf)
        Route::get('/pemohon', [AdminSurat::class, 'applicants'])->name('pemohon.index');
        Route::get('/surat',        [AdminSurat::class, 'index'])->name('surat.index');
        Route::get('/surat/{id}',   [AdminSurat::class, 'show'])->name('surat.show');
        Route::delete('/surat/{id}', [AdminSurat::class, 'destroy'])->name('surat.destroy'); // opsional
    });

Route::middleware(['auth', 'role:FINANCE'])
    ->prefix('finance')
    ->as('finance.')
    ->group(function () {
        Route::get('/dashboard', fn() => view('finance.dashboard'))->name('dashboard');

        Route::get('/surat/inbox', [FSurat::class, 'inbox'])->name('surat.inbox');
        Route::get('/surat/{id}',  [FSurat::class, 'show'])->name('surat.show');
        Route::post('/surat/{id}/approve', [FSurat::class, 'approve'])->name('surat.approve');
        Route::post('/surat/{id}/reject',  [FSurat::class, 'reject'])->name('surat.reject');
    });

Route::middleware(['auth', 'role:ACADEMIC'])
    ->prefix('akademik')->as('akademik.')->group(function () {
        Route::view('/dashboard', 'akademik.dashboard')->name('dashboard');

        Route::get('/surat/inbox', [ASurat::class, 'inbox'])->name('surat.inbox');
        Route::get('/surat/{id}',  [ASurat::class, 'show'])->name('surat.show');

        Route::post('/surat/{id}/approve', [ASurat::class, 'approve'])->name('surat.approve');
        Route::post('/surat/{id}/reject',  [ASurat::class, 'reject'])->name('surat.reject');
    });

Route::middleware(['auth', 'role:ADMINISTRASI'])
    ->prefix('administrasi')->as('administrasi.')->group(function () {
        Route::view('/dashboard', 'administrasi.dashboard')->name('dashboard');

        Route::get('/surat/inbox', [ADSurat::class, 'inbox'])->name('surat.inbox');
        Route::get('/surat/{id}',  [ADSurat::class, 'show'])->name('surat.show');

        Route::post('/surat/{id}/finalize', [ADSurat::class, 'finalize'])->name('surat.finalize');
        Route::post('/surat/{id}/archive',  [ADSurat::class, 'archive'])->name('surat.archive');
    });
