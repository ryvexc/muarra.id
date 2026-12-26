<?php

use App\Helpers\JournalHelper;
use App\Http\Controllers\AbsensiStaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\InventoryHistoryController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WalletTransactionController;
use App\Http\Middleware\AnyAuthentication;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\ResolveTenant;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index')->middleware(AnyAuthentication::class);

Route::prefix('/orders')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('order.index');
    Route::get('/export', [OrderController::class, 'export'])->name('order.export');
});

Route::prefix('/shifts')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [ShiftController::class, 'index'])->name('shift.index');
    Route::get('/{id}', [ShiftController::class, 'view'])->name('shift.view');
});

Route::prefix('/branch')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [BranchController::class, 'index'])->name('branch.index');
    Route::post('/', [BranchController::class, 'post'])->name('branch.post');
    Route::put('/{id}', [BranchController::class, 'edit'])->name('branch.edit');
    Route::delete('/{id}', [BranchController::class, 'delete'])->name('branch.delete');
    Route::get('/export', [BranchController::class, 'export'])->name('branch.export');
});

Route::prefix('/staff')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/absensi', [AbsensiStaffController::class, 'index'])->name('staff.absensi.index');
    Route::get('/absensi/logs', [AbsensiStaffController::class, 'logs'])->name('staff.absensi.logs');
    Route::post('/', [StaffController::class, 'post'])->name('staff.post');
    Route::put('/{id}', [StaffController::class, 'edit'])->name('staff.edit');
    Route::delete('/{id}', [StaffController::class, 'delete'])->name('staff.delete');
    Route::get('/export', [StaffController::class, 'export'])->name('staff.export');
});

Route::prefix('/products')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('product.index');
    Route::post('/', [ProductController::class, 'post'])->name('product.post');
    Route::get('/create', [ProductController::class, 'create'])->name('product.create');
    Route::get('/edit/{id}', [ProductController::class, 'editForm'])->name('product.edit.form');
    Route::put('/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::delete('/{id}', [ProductController::class, 'delete'])->name('product.delete');
    Route::get('/export', [ProductController::class, 'export'])->name('product.export');
});

Route::prefix('/categories')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/', [CategoryController::class, 'postCategory'])->name('category.post');
    Route::put('/{id}', [CategoryController::class, 'editCategory'])->name('category.edit');
    Route::delete('/{id}', [CategoryController::class, 'deleteCategory'])->name('category.delete');

    Route::prefix('/sub')->middleware(AnyAuthentication::class)->group(function () {
        Route::post('/', [CategoryController::class, 'postSubCategory'])->name('category.sub.post');
        Route::put('/{id}', [CategoryController::class, 'editSubCategory'])->name('category.sub.edit');
        Route::delete('/{id}', [CategoryController::class, 'deleteSubCategory'])->name('category.sub.delete');
    });
});

Route::prefix('/discount')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [DiscountController::class, 'index'])->name('discount.index');
    Route::post('/', [DiscountController::class, 'post'])->name('discount.post');
    Route::put('/{id}', [DiscountController::class, 'edit'])->name('discount.edit');
});

Route::prefix('/stocks')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [StockController::class, 'index'])->name('stock.index');
    Route::post('/', [StockController::class, 'post'])->name('stock.post');
    Route::put('/{id}', [StockController::class, 'edit'])->name('stock.edit');
    Route::delete('/{id}', [StockController::class, 'delete'])->name('stock.delete');
    Route::get('/export', [StockController::class, 'export'])->name('stock.export');

    Route::prefix('/report')->middleware(AnyAuthentication::class)->group(function () {
        Route::get('/', [StockOpnameController::class, 'index'])->name('stock-report.index');
        Route::get('/view/{id}', [StockOpnameController::class, 'view'])->name('stock-report.view');
        Route::get('/new', [StockOpnameController::class, 'new'])->name('stock-report.new');
        Route::post('/new', [StockOpnameController::class, 'createReport'])->name('stock-report.post');
    });
});

Route::prefix('/auth')->group(function () {
    Route::get('/signin', [AuthController::class, 'signin'])->name('auth.signin');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware(AnyAuthentication::class);
});

Route::prefix('/finance')->middleware(AnyAuthentication::class)->group(function () {
    Route::prefix('/wallet')->group(function () {
        Route::get('/main', [WalletController::class, 'main'])->name('wallet.main.index');
        Route::get('/history', [WalletTransactionController::class, 'index'])->name('wallet.history.index');
        Route::get('/history/get-statement', [WalletTransactionController::class, 'exportStatement'])->name('wallet.history.get-statement');
        Route::get('/branch', [WalletController::class, 'tenant'])->name('wallet.branch');
    });
});

Route::prefix('/tenants')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [TenantController::class, 'index'])->name('tenant.index');
    Route::post('/', [TenantController::class, 'post'])->name('tenant.post');
    Route::put('/{id}', [TenantController::class, 'edit'])->name('tenant.edit');
    Route::delete('/{id}', [TenantController::class, 'delete'])->name('tenant.delete');
});

Route::prefix('/settings')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/', [SettingsController::class, 'post'])->name('settings.post');
    Route::post('/landing-page/banners', [SettingsController::class, 'storeBanner'])->name('settings.landing.banners.store');
    Route::delete('/landing-page/banners', [SettingsController::class, 'deleteBanner'])->name('settings.landing.banners.delete');
});

Route::prefix('/registered-users')->middleware(Authenticate::class)->group(function () {
    Route::get('/', [RegisteredUserController::class, 'index'])->name('registered-user.index');
});

Route::prefix('/supply')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [SupplyController::class, 'index'])->name('supply.index');
    Route::post('/', [SupplyController::class, 'post'])->name('supply.post');
});

Route::prefix('/history')->middleware(AnyAuthentication::class)->group(function () {
    Route::get('/', [InventoryHistoryController::class, 'index'])->name('inventory-history.index');
    Route::get('/export', [InventoryHistoryController::class, 'export'])->name('inventory-history.export');
});

Route::get('/test-log', function () {
    JournalHelper::event('TEST', [
        'hello' => 'world',
    ]);

    return 'done';
})->middleware(Authenticate::class);

Route::prefix('journal')->group(function () {
    Route::get('/event', function () {
        $path = storage_path('journals/event.log');

        $logs = collect();

        if (file_exists($path)) {
            $logs = collect(file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES))
                ->map(fn ($line) => json_decode($line, true))
                ->reverse()
                ->values();
        }

        return view('page.journal.event', compact('logs'));
    });
})->middleware(Authenticate::class);

Route::domain('{tenant}.'.config('app.domain'))
    ->middleware(ResolveTenant::class)
    ->group(function () {
        Route::get('/', [LandingPageController::class, 'index'])->name('landing.home');
        Route::get('/menu', [LandingPageController::class, 'menu'])->name('landing.menu');
        Route::get('/promo', [LandingPageController::class, 'promo'])->name('landing.promo');

        Route::prefix('auth')->group(function () {
            Route::get('signin', [CustomerController::class, 'signin'])->name('customer.auth.signin');
        });
    });
