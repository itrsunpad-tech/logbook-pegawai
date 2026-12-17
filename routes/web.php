<?php

use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\RekapLogbookController;
use App\Http\Controllers\Admin\KepegawaianController;
use App\Http\Controllers\Admin\SidikJariController;
use App\Http\Controllers\Admin\CutoffController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'logbook.index');
    }

    return redirect()->route('login');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'logbook.index');
    }

    return view('auth.login');
})->name('login');

// Google OAuth
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

// Logbook
Route::middleware(['auth', 'bukan.dummy'])
    ->prefix('logbook')
    ->name('logbook.')
    ->group(function () {
        Route::get('/', [LogbookController::class, 'index'])
            ->name('index');

        Route::get('/jadwal-fingerprint', [LogbookController::class, 'jadwalFingerprint'])
            ->name('fingerprint-schedule');

        Route::get('/form-keterlambatan', [LogbookController::class, 'unduhFormKeterlambatan'])
            ->name('form-keterlambatan');

        Route::post('/', [LogbookController::class, 'store'])
            ->name('store');

        Route::patch('/{logbook}/ringkasan', [LogbookController::class, 'updateRingkasan'])
            ->name('ringkasan.update');

        Route::get('/{logbook}/bukti', [LogbookController::class, 'bukti'])
            ->name('bukti');

        Route::patch('/{logbook}/banding', [LogbookController::class, 'banding'])
            ->name('banding');
    });

// Ping connection
Route::get('/ping', function () {
    return response()->json([
        'ok' => true,
        'time' => now()->timestamp,
    ]);
})->middleware('auth')->name('ping');

// Admin / HC
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Rekap logbook per instalasi dan pegawai
        Route::get('/rekap', [RekapLogbookController::class, 'index'])->name('rekap.index');
        Route::get('/cutoff', [CutoffController::class, 'index'])->name('cutoff.index');
        Route::post('/cutoff', [CutoffController::class, 'store'])->name('cutoff.store');
        Route::get('/cutoff/tarik', [CutoffController::class, 'tarik'])->name('cutoff.tarik');
        Route::get('/cutoff/{periode}/excel', [CutoffController::class, 'excel'])->name('cutoff.excel');
        Route::delete('/cutoff/{periode}', [CutoffController::class, 'destroy'])->name('cutoff.destroy');
        Route::get('/rekap/pegawai/{user}/excel', [RekapLogbookController::class, 'excel'])->name('rekap.pegawai.excel');
        Route::get('/rekap/pegawai/{user}', [RekapLogbookController::class, 'pegawai'])->name('rekap.pegawai');

        // Kepegawaian
        Route::get('/kepegawaian', [KepegawaianController::class, 'index'])
            ->name('kepegawaian.index');

        Route::get('/kepegawaian/{user}', [KepegawaianController::class, 'show'])
            ->name('kepegawaian.show');

        Route::patch('/kepegawaian/{user}/overview', [KepegawaianController::class, 'updateOverview'])
            ->name('kepegawaian.update-overview');

        Route::patch('/kepegawaian/{user}/sistem', [KepegawaianController::class, 'updateRole'])
            ->name('kepegawaian.update-role');

        Route::patch('/kepegawaian/{user}/kontak', [KepegawaianController::class, 'updateKontak'])
            ->name('kepegawaian.update-kontak');

        // Sidik jari (live)
        Route::get('/sidik-jari', [SidikJariController::class, 'index'])
            ->name('sidik-jari.index');

        Route::get('/sidik-jari/terbaru', [SidikJariController::class, 'terbaru'])
            ->name('sidik-jari.terbaru');

        Route::post('/sidik-jari/buka-akses-logbook', [SidikJariController::class, 'bukaAksesLogbook'])
            ->name('sidik-jari.buka-akses-logbook');

        Route::post('/sidik-jari/reset-waktu', [SidikJariController::class, 'resetWaktu'])
            ->name('sidik-jari.reset-waktu');

        Route::post('/sidik-jari/ubah-status', [SidikJariController::class, 'ubahStatus'])
            ->name('sidik-jari.ubah-status');

        // ACC logbook
        Route::get('/logbook', [AdminLogbookController::class, 'index'])
            ->name('logbook.index');

        Route::get('/logbook/pegawai/{user}', [AdminLogbookController::class, 'show'])
            ->name('logbook.pegawai');

        Route::patch('/logbook/{logbook}/setujui', [AdminLogbookController::class, 'setujui'])
            ->name('logbook.setujui');

        Route::post('/logbook/pegawai/{user}/setujui-terpilih', [AdminLogbookController::class, 'setujuiTerpilih'])
            ->name('logbook.setujui-terpilih');
        Route::post('/logbook/pegawai/{user}/tolak-terpilih', [AdminLogbookController::class, 'tolakTerpilih'])
            ->name('logbook.tolak-terpilih');

        Route::patch('/logbook/{logbook}/tolak', [AdminLogbookController::class, 'tolak'])
            ->name('logbook.tolak');

        Route::patch('/kepegawaian/{user}/data-pribadi', [KepegawaianController::class, 'updateDataPribadi'])
            ->name('kepegawaian.update-data-pribadi');

        Route::patch('/kepegawaian/{user}/pekerjaan', [KepegawaianController::class, 'updatePekerjaan'])
            ->name('kepegawaian.update-pekerjaan');

        Route::patch('/kepegawaian/{user}/perbankan', [KepegawaianController::class, 'updatePerbankan'])
            ->name('kepegawaian.update-perbankan');
    });
