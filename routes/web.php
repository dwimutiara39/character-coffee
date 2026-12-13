<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BaristaController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TableController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/track/{orderNumber}', [BaristaController::class, 'track'])->name('orders.track');
Route::get('/qr/{token}', [TableController::class, 'menuByQr'])->name('qr.menu');

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/authenticate', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('login.logout');
    Route::post('/switch-user', [LoginController::class, 'switchUser'])->name('login.switch_user');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/show', [DashboardController::class, 'show'])->name('dashboard.show');
    Route::get('/dashboard/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::put('/dashboard/update', [DashboardController::class, 'update'])->name('dashboard.update');

    Route::resource('/user', UserController::class)->middleware('role:admin');

    Route::get('/menu', function () {
        return view('menu.index', [
            'title' => 'Menu & Kategori',
            'categories' => \App\Models\Category::with('products')->orderBy('sort_order')->get(),
            'modifierGroups' => \App\Models\ModifierGroup::with('modifiers')->get(),
        ]);
    })->name('menu.index');

    Route::get('/tables', function () {
        return view('tables.index', [
            'title' => 'Meja & QR Code',
            'tables' => \App\Models\CafeTable::orderBy('table_number')->get(),
        ]);
    })->name('tables.index');

    Route::get('/orders', function () {
        return view('orders.index', [
            'title' => 'Pesanan & POS',
            'orders' => \App\Models\Order::with(['table', 'cashier', 'items.product', 'items.modifiers'])->latest()->get(),
        ]);
    })->name('orders.index');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    Route::get('/barista', [BaristaController::class, 'index'])->name('barista.index');
    Route::patch('/barista/orders/{order}/status', [BaristaController::class, 'updateStatus'])->name('barista.update_status');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export_csv');

    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::put('/setting/{setting}/update', [SettingController::class, 'update'])->name('setting.update');
});
