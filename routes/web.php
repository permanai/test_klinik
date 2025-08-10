<?php

use App\Exports\TindakanExport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SoapController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\TindakanController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\LayananPoliController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PractitionerController;
use App\Http\Controllers\TransaksiObatController;
use App\Http\Controllers\PractitionerGroupController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:admin|petugas|kasir|dokter'])->group(function () {
    Route::resource('users', AuthController::class)->except(['show']);
});


Route::middleware(['auth', 'role:admin|petugas|kasir|dokter'])->group(function () {
    Route::view('/dashboard', 'dashboard.dashboard')->name('dashboard');

    Route::resource('data_user', AuthController::class)
        ->except(['show'])
        ->names([
            'index'   => 'dashboard.admin.data_user.index',
            'create'  => 'dashboard.admin.data_user.create',
            'store'   => 'dashboard.admin.data_user.store',
            'edit'    => 'dashboard.admin.data_user.edit',
            'update'  => 'dashboard.admin.data_user.update',
            'destroy' => 'dashboard.admin.data_user.destroy',
        ]);
    Route::resource('data_layanan', LayananPoliController::class)
        ->parameters([
            'data_layanan' => 'poli'
        ])
        ->except(['show'])
        ->names([
            'index'   => 'dashboard.admin.data_layanan.index',
            'create'  => 'dashboard.admin.data_layanan.create',
            'store'   => 'dashboard.admin.data_layanan.store',
            'edit'    => 'dashboard.admin.data_layanan.edit',
            'update'  => 'dashboard.admin.data_layanan.update',
            'destroy' => 'dashboard.admin.data_layanan.destroy',
        ]);
    Route::resource('data_obat', ObatController::class)
        ->parameters([
            'data_obat' => 'obat'
        ])
        ->except(['show'])
        ->names([
            'index'   => 'dashboard.admin.data_obat.index',
            'create'  => 'dashboard.admin.data_obat.create',
            'store'   => 'dashboard.admin.data_obat.store',
            'edit'    => 'dashboard.admin.data_obat.edit',
            'update'  => 'dashboard.admin.data_obat.update',
            'destroy' => 'dashboard.admin.data_obat.destroy',
        ]);

    Route::group(['prefix' => 'petugas_pendaftaran', 'middleware' => 'auth'], function () {
        Route::get('/index', [PasienController::class, 'index'])->name('pasien.index');
        Route::get('/create', [PasienController::class, 'create'])->name('pasien.create');
        Route::post('/store', [PasienController::class, 'store'])->name('pasien.store');
        Route::get('/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
        Route::put('/{pasien}/update', [PasienController::class, 'update'])->name('pasien.update');
        Route::delete('/{pasien}/delete', [PasienController::class, 'destroy'])->name('pasien.destroy');
    });

    Route::resource('data_tindakan', TindakanController::class)
        ->parameters([
            'data_tindakan' => 'tindakan'
        ])
        ->except(['show'])
        ->names([
            'index'   => 'dashboard.admin.data_tindakan.index',
            'create'  => 'dashboard.admin.data_tindakan.create',
            'store'   => 'dashboard.admin.data_tindakan.store',
            'edit'    => 'dashboard.admin.data_tindakan.edit',
            'update'  => 'dashboard.admin.data_tindakan.update',
            'destroy' => 'dashboard.admin.data_tindakan.destroy',
        ]);

    Route::prefix('pemeriksaan')->name('pemeriksaan.')->group(function () {
        Route::post('{pemeriksaan}/tindakan', [PemeriksaanController::class, 'store'])->name('tindakan.store');
        // Route::post('pemeriksaan/store', [PemeriksaanController::class, 'store'])->name('pemeriksaan.store');
        // Route::get('pemeriksaan/{pemeriksaan}', [PemeriksaanController::class, 'create'])->name('pemeriksaan.create');
        Route::delete('{pemeriksaan}/tindakan/{tindakan}', [PemeriksaanController::class, 'destroy'])->name('tindakan.destroy');
    });
    Route::post('/transaksi-obat/store', [TransaksiObatController::class, 'store'])->name('transaksi_obat.store');
    Route::get('/transaksi-obat/create', [TransaksiObatController::class, 'create'])->name('transaksi_obat.create');


    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/kasir', [TransaksiObatController::class, 'index'])->name('kasir.index');
    });
    // Route::post('/diagnosa/store', [PendaftaranController::class, 'store'])->name('diagnosa.store');

    Route::get('kunjungan/riwayat', [PendaftaranController::class, 'riwayat'])->name('kunjungan.riwayat');
    Route::resource('pasien', PasienController::class);
    Route::get('/pasien-create', [PasienController::class, 'create'])->name('pasien.create');
    Route::resource('kunjungan', PendaftaranController::class);
    Route::get('/kunjungan-create', [PendaftaranController::class, 'create'])->name('kunjungan.create');
    Route::resource('antrian', PemeriksaanController::class);
    Route::post('/soap', [SoapController::class, 'store'])->name('soap.store');
    Route::get('/rekam-medis', [RekamMedisController::class, 'index'])->name('rekam-medis.index');
    Route::get('/antrian-pemeriksaan/{id}', [PemeriksaanController::class, 'create'])->name('antrian.pemeriksaan');
    Route::view('/farmasi', 'dashboard.main-menu.farmasi.index')->name('farmasi.index');
    Route::view('/kasir', 'dashboard.main-menu.kasir.index')->name('kasir.index');
    Route::get('/rekam-medis/fetch', [RekamMedisController::class, 'fetch'])->name('rekam-medis.fetch');

    Route::view('/obat', 'dashboard.master-data.obat.index')->name('obat.index');
    Route::view('/tindakan', 'dashboard.master-data.tindakan.index')->name('tindakan.index');
    Route::view('/diagnosa', 'dashboard.master-data.diagnosa.index')->name('diagnosa.index');

    Route::get('/practitioner', [PractitionerController::class, 'index'])->name('practitioner.index');
    Route::post('/practitioner/store', [PractitionerController::class, 'store'])->name('practitioner.store');
    Route::delete('/practitioner/{practitioner}', [PractitionerController::class, 'destroy'])->name('practitioner.destroy');

    Route::get('/practitioner-group', [PractitionerGroupController::class, 'index'])->name('practitioner-group.index');
    Route::post('/practitioner-group/store', [PractitionerGroupController::class, 'store'])->name('practitioner-group.store');
    Route::delete('/practitioner-group/{practitionerGroup}', [PractitionerGroupController::class, 'destroy'])->name('practitioner-group.destroy');
});

Route::get('/export-tindakan', function () {
    return Excel::download(new TindakanExport, 'data_tindakan.xlsx');
})->name('export.tindakan');

require __DIR__ . '/auth.php';


Route::resource('pasiens', App\Http\Controllers\PasienController::class)->except('create', 'edit', 'show');
Route::resource('practitioners', App\Http\Controllers\PractitionerController::class)->except('create', 'edit', 'show');
Route::resource('pendaftarans', App\Http\Controllers\PendaftaranController::class)->except('create', 'edit', 'show');
