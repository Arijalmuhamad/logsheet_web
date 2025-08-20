<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MstBusinessUnitController;
use App\Http\Controllers\MstPlantController;
use App\Http\Controllers\MstUserController;
use App\Http\Controllers\MstMastervalueController;
use App\Http\Controllers\MstRoleController;
use App\Http\Controllers\RptQualityController;
use App\Models\MMastervalue;
/*
|--------------------------------------------------------------------------
| Guest Routes (Login)
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('root');


Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Protected)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Master Data
    |--------------------------------------------------------------------------
    */
    Route::resource('business-unit', MstBusinessUnitController::class);
    Route::resource('master-role', MstRoleController::class);
    Route::resource('master-plant', MstPlantController::class);
    Route::resource('user', MstUserController::class)->only(['index']);
    Route::resource('master-value', MstMastervalueController::class);


    /*
    |--------------------------------------------------------------------------
    | Report: F/RFA-001 - Quality Report
    |--------------------------------------------------------------------------
    */
    Route::resource('report-quality', RptQualityController::class)->only(['index', 'show']);
    Route::get('/report-quality-preview', [RptQualityController::class, 'exportLayoutPreview'])->name('report-quality.export.view');
    Route::get('/report-quality-excel', [RptQualityController::class, 'exportExcel'])->name('report-quality.export');
    Route::get('/report-quality-pdf', [RptQualityController::class, 'exportPdf'])->name('report-quality.export.pdf');
});
