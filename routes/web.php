<?php

use App\Http\Controllers\InspectionController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\ProfileController;
use App\Models\Asset;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::patch('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy')->middleware('role:admin');

    Route::get('/assets/export/geojson', [AssetController::class, 'exportGeoJson'])->name('assets.export.geojson');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/inspections/export/csv', [InspectionController::class, 'exportCsv'])->name('inspections.export.csv');

    Route::get('/inspections', [InspectionController::class, 'index'])->name('inspections.index');
    Route::get('/inspections/create', [InspectionController::class, 'create'])->name('inspections.create');
    Route::post('/inspections', [InspectionController::class, 'store'])->name('inspections.store');
    Route::delete('/inspections/{inspection}', [InspectionController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('inspections.destroy');

});

require __DIR__.'/auth.php';
