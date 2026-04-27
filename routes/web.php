<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskTemplateController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\RotaController;
use App\Http\Controllers\SurgeryController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\IncidentController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('verified')->name('dashboard');
    Route::get('/dashboard/report', [DashboardController::class, 'generateCqcReport'])->middleware('verified')->name('dashboard.report');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/history', [TaskController::class, 'history'])->name('tasks.history');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    
    Route::post('/task-templates', [TaskTemplateController::class, 'store'])->name('task-templates.store');
    Route::put('/task-templates/{template}', [TaskTemplateController::class, 'update'])->name('task-templates.update');
    Route::delete('/task-templates/{template}', [TaskTemplateController::class, 'destroy'])->name('task-templates.destroy');
    
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/history', [StockController::class, 'history'])->name('stock.history');
    Route::post('/stock/check', [StockController::class, 'submitCheck'])->name('stock.check');
    Route::post('/stock/items', [StockController::class, 'store'])->name('stock.items.store');
    Route::put('/stock/items/{item}', [StockController::class, 'update'])->name('stock.items.update');
    Route::delete('/stock/items/{item}', [StockController::class, 'destroy'])->name('stock.items.destroy');
    
    Route::get('/rota', [RotaController::class, 'index'])->name('rota.index');
    Route::post('/rota/assign/ajax', [RotaController::class, 'assignAjax'])->name('rota.assign.ajax');
    Route::post('/rota/remove/ajax', [RotaController::class, 'removeAjax'])->name('rota.remove.ajax');
    Route::post('/rota/publish', [RotaController::class, 'publishWeek'])->name('rota.publish');
    
    Route::get('/surgeries', [SurgeryController::class, 'index'])->name('surgeries.index');
    Route::post('/surgeries', [SurgeryController::class, 'store'])->name('surgeries.store');
    Route::put('/surgeries/{surgery}', [SurgeryController::class, 'update'])->name('surgeries.update');
    Route::delete('/surgeries/{surgery}', [SurgeryController::class, 'destroy'])->name('surgeries.destroy');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::post('/staff/{user}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggle-status');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/logo', [ProfileController::class, 'updateLogo'])->name('site.logo.update');

    // Incidents & Issues
    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::post('/incidents', [IncidentController::class, 'store'])->name('incidents.store');
    Route::patch('/incidents/{incident}/status', [IncidentController::class, 'updateStatus'])->name('incidents.update-status');
});

Route::get('/run-migrations-force', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return 'Migrations executed successfully. Output: <br><pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

require __DIR__.'/auth.php';
