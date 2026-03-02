<?php

use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

use App\Models\Operator;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParameterFillingController;

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\ArsipExportController;
use App\Http\Controllers\KadaluarsaController;
use App\Http\Controllers\MusnahController;
use App\Http\Controllers\LogAktivitasController;

use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\DasarHukumController;
use App\Http\Controllers\PanduanPenggunaanController;
use App\Http\Controllers\LaporanController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PasswordController;

use App\Exports\KlasifikasiTemplateExport;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\PreheatingController;
use App\Http\Controllers\PaperController;
use App\Http\Controllers\ParameterStandardController;
use App\Http\Controllers\RunhourController;
use App\Http\Controllers\StripController;
use App\Http\Controllers\fgController;
use App\Http\Controllers\TLController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\AtController;
use App\Http\Controllers\UhtController;
use App\Http\Controllers\PrepCheckController;
use App\Http\Controllers\ProdController;
use App\Http\Controllers\PrepCheckUhtController;
use App\Http\Controllers\ProdUhtController;
use App\Http\Controllers\NotesAtController;
use App\Http\Controllers\NotesUhtController;
use App\Http\Controllers\AimedController;
use App\Http\Controllers\HistoricalsController;
use App\Http\Controllers\MixingController;
use PhpOffice\PhpSpreadsheet\Calculation\Engine\Operands\Operand;

/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/

Route::middleware(['guest'])->group(function () {
    Route::redirect('/', 'login');
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ================= DASHBOARD =================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // ================= PARAMETER FILLING =================
    Route::get('parameterfilling/dashboard', [ParameterFillingController::class, 'fildashboard'])
        ->name('parameterfilling.dashboard');
    Route::resource('parameterfilling', ParameterFillingController::class);
    Route::get('parameterfilling-export', [ParameterFillingController::class, 'export'])
        ->name('parameterfilling.export');

    // ================= PRODUKSI =================
    Route::resource('batch', BatchController::class);
    Route::get('batch-export', [BatchController::class, 'export'])
        ->name('batch.export');

    Route::resource('preheating', PreheatingController::class);
    Route::resource('paper', PaperController::class);
    Route::resource('strip', StripController::class);
    Route::resource('runhour', RunhourController::class);
    Route::resource('parameter-standards', ParameterStandardController::class);

    // ================= FINISH GOOD =================
    Route::get('fg', [fgController::class, 'index'])->name('fg.index');
    Route::get('fg/create', [fgController::class, 'create'])->name('fg.create');
    Route::post('fg', [fgController::class, 'store'])->name('fg.store');
    Route::get('fg/show', [fgController::class, 'show'])->name('fg.show');
    Route::get('fg/dashboard', [fgController::class, 'dashboard'])->name('fg.dashboard');
    Route::get('fg/{fg}/edit', [fgController::class, 'edit'])->name('fg.edit');
    Route::put('fg/{fg}', [fgController::class, 'update'])->name('fg.update');
    Route::delete('fg/{fg}', [fgController::class, 'destroy'])->name('fg.destroy');
    Route::post('fg/sign', [fgController::class, 'sign'])->name('fg.sign');

    // ================= MASTER DATA =================
    Route::resource('tl', TLController::class);
    Route::resource('operator', OperatorController::class);
    Route::resource('area', controller: AreaController::class);

    // ================= AT =================
    Route::get('/at/dashboard', [AtController::class, 'atdashboard'])
        ->name('at.dashboard');

    Route::get(
        '/operators/by-team-leader/{teamLeader}',
        [AtController::class, 'operatorsByTeamLeader']
    );

    Route::resource('at', AtController::class);
    Route::post('/at/{at}/notes', [AtController::class, 'updateNotes'])
        ->name('at.updateNotes');

    // ================= PRODUCTION =================
    Route::resource('production', ProdController::class);

    Route::get('production/end/create', [ProdController::class, 'createEnd'])
        ->name('production.end.create');

    Route::post('production/end', [ProdController::class, 'storeEnd'])
        ->name('production.end.store');

    // ================= PREP CHECK =================
    Route::resource('prep-check', PrepCheckController::class);

    Route::get('endprod', [ProdController::class, 'indexEnd'])->name('endprod.index');
    Route::get('endprod/create', [ProdController::class, 'createEnd'])->name('endprod.create');
    Route::post('endprod', [ProdController::class, 'storeEnd'])->name('endprod.store');
    Route::get('endprod/{endProd}', [ProdController::class, 'showEnd'])->name('endprod.show');
    Route::get('endprod/{endProd}/edit', [ProdController::class, 'editEnd'])->name('endprod.edit');
    Route::put('endprod/{endProd}', [ProdController::class, 'updateEnd'])->name('endprod.update');
    Route::delete('endprod/{endProd}', [ProdController::class, 'destroyEnd'])->name('endprod.destroy');

    /* ================= UHT ================= */
    Route::get('/uht/dashboard', [UhtController::class, 'uhtdashboard'])
        ->name('uht.dashboard');

    Route::resource('uht', UhtController::class);
    Route::post('/uht/{uht}/notes', [UhtController::class, 'updateAtNotes'])
        ->name('uht.updateAtNotes');

    Route::resource('prep-check-uht', PrepCheckUhtController::class);

    Route::resource('prod-uht', ProdUhtController::class);
    Route::get('endproduht', [ProdUhtController::class, 'indexEnd'])
        ->name('endproduht.index');

    Route::get('endproduht/create', [ProdUhtController::class, 'createEnd'])
        ->name('endproduht.create');

    Route::post('endproduht', [ProdUhtController::class, 'storeEnd'])
        ->name('endproduht.store');

    Route::get('endproduht/{endproduht}', [ProdUhtController::class, 'showEnd'])
        ->name('endproduht.show');

    Route::get('endproduht/{endproduht}/edit', [ProdUhtController::class, 'editEnd'])
        ->name('endproduht.edit');

    Route::put('endproduht/{endproduht}', [ProdUhtController::class, 'updateEnd'])
        ->name('endproduht.update');

    Route::delete('endproduht/{endproduht}', [ProdUhtController::class, 'destroyEnd'])
        ->name('endproduht.destroy');

    Route::resource('notes-at', NotesAtController::class);

    Route::resource('notes-uht', NotesUhtController::class);

    // ================= AIMED =================
    Route::get('/aimed/dashboard', [AimedController::class, 'dashboardaimed'])
        ->name('aimed.dashboard');
    Route::resource('aimed', AimedController::class);

    Route::resource('historicals', HistoricalsController::class);

    Route::get(
        '/historicals/operators/by-team-leader/{teamLeader}',
        [HistoricalsController::class, 'operatorsByTeamLeader']
    )->name('historicals.operators.byTeamLeader');
    // ================= PASSWORD =================
    Route::get('/password', [PasswordController::class, 'edit'])
        ->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])
        ->name('password.update');

    // ================= Mixing =================
    Route::get('/mixing/dashboard', [MixingController::class, 'dashboardmix'])
        ->name('mixing.dashboard');
    // =====================================================
    //  USER & ROLE (HANYA ADMIN - ROLE ID 15)
    // =====================================================
    Route::middleware(['role:15'])->group(function () {

        Route::resource('user', UserController::class)
            ->except(['show']);

        Route::get('/user/role', [RoleController::class, 'index'])
            ->name('role.role');

        Route::get('/user/role/tambah', [RoleController::class, 'create'])
            ->name('user.create-role');

        Route::post('/user/role', [RoleController::class, 'store'])
            ->name('role.store');

        Route::get('/role/ubah/{id}', [RoleController::class, 'edit'])
            ->name('role.edit-role');

        Route::put('/user/role/{id}', [RoleController::class, 'update'])
            ->name('user.update-role');

        Route::delete('/role/{id}', [RoleController::class, 'destroy'])
            ->name('role.destroy');
    });

    // ================= KHUSUS ROLE 2 (NANTI SAJA) =================
    Route::middleware(['role:2'])->group(function () {
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
        Route::get('/profil/ubah', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    });
    /*
    |--------------------------------------------------------------------------
    | ROLE = ARSIPARIS (1)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:1'])->group(function () {

        // Route::post('/arsip', [ArsipController::class, 'store'])->name('arsip.store');
        // Route::get('/arsip/ubah/{id}', [ArsipController::class, 'edit'])->name('arsip.edit');
        // Route::put('/arsip/{id}', [ArsipController::class, 'update'])->name('arsip.update');
        // Route::put('/arsip/{nomor_dokumen}/verifikasi', [ArsipController::class, 'updateVerifikasi'])->name('arsip.verifikasi');
        // Route::post('/generate-kode-dokumen', [ArsipController::class, 'generateKodeDokumen'])->name('arsip.generateKodeDokumen');

        // Route::put('/arsip/{id}/replace/{index}', [ArsipController::class, 'replaceFile'])->name('arsip.replaceFile');
        // Route::delete('/arsip/{id}/file/{index}', [ArsipController::class, 'deleteFile'])->name('arsip.deleteFile');

        // Route::post('/kadaluarsa/musnahkan', [KadaluarsaController::class, 'musnahkanManual'])
        //     ->name('kadaluarsa.musnahkanManual');

        // // KLASIFIKASI
        // Route::resource('klasifikasi', KlasifikasiController::class);
        // Route::post('/klasifikasi/import', [KlasifikasiController::class, 'import'])->name('klasifikasi.import');
        // Route::get('/klasifikasi/export', [KlasifikasiController::class, 'export'])->name('klasifikasi.export');

        Route::get('/klasifikasi/template/download', function () {
            return Excel::download(
                new KlasifikasiTemplateExport,
                'template_klasifikasi.xlsx'
            );
        })->name('klasifikasi.template.download');

        // PANDUAN
        Route::get('/panduan/tambah', [PanduanPenggunaanController::class, 'create'])->name('panduan.create');
        Route::get('/panduan-penggunaa/ubah/{id}', [PanduanPenggunaanController::class, 'edit'])->name('panduan.edit');
        Route::put('/panduan-penggunaa/{id}', [PanduanPenggunaanController::class, 'update'])->name('panduan.update');
        Route::delete('/panduan/{id}', [PanduanPenggunaanController::class, 'destroy'])->name('panduan.destroy');
        Route::get('/panduan/export', [PanduanPenggunaanController::class, 'export'])->name('panduan.export');
        Route::put('/panduan/{id}/replace/{index}', [PanduanPenggunaanController::class, 'replaceFile'])->name('panduan.replaceFile');
        Route::delete('/panduan/{id}/file/{index}', [PanduanPenggunaanController::class, 'deleteFile'])->name('panduan.deleteFile');

        // LAPORAN
        // Route::get('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
    });



    /*
    |--------------------------------------------------------------------------
    | LAINNYA
    |--------------------------------------------------------------------------
    */

    Route::view('/tentang', 'tentang.index')->name('tentang');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
