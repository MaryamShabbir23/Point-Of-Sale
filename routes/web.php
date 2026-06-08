<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\TaxSettingController;

Route::get('/', fn() => redirect('admin/login'));

Route::prefix('admin')
    ->namespace('App\Http\Controllers\Admin')
    ->group(function () {

    Route::match(['get', 'post'], 'login', [AdminController::class, 'login']);

    // ── License: admin auth + super.admin only, bypasses license.check ───
    Route::group(['middleware' => ['admin', 'super.admin']], function () {
        Route::get('license',               [LicenseController::class, 'index']);
        Route::post('license/activate',     [LicenseController::class, 'activate']);
        Route::post('license/regenerate',   [LicenseController::class, 'regenerate']);
        Route::post('license/export-token', [LicenseController::class, 'exportToken']);
        Route::post('license/store-key',    [LicenseController::class, 'generateStoreKey']);
    });

    // ── Store switcher: super admin only, no license gate ────────────────
    Route::get('switch-store/{storeId}', [StoreController::class, 'switchStore'])
        ->middleware(['admin', 'super.admin']);

    // ── All authenticated routes: admin + device + license ───────────────
    Route::group(['middleware' => ['admin', 'device.check', 'license.check']], function () {

        // Dashboard & profile (no permission gate — all logged-in admins)
        Route::get('dashboard', [AdminController::class, 'dashboard']);
        Route::match(['get', 'post'], 'update-password', [AdminController::class, 'updatePassword']);
        Route::match(['get', 'post'], 'update-admin-details', [AdminController::class, 'updateAdminDetails']);
        Route::post('check-current-password', [AdminController::class, 'checkCurrentPassword']);
        Route::get('logout', [AdminController::class, 'logout']);

        // Users (section 3 – settings)
        Route::group(['middleware' => 'permission:3'], function () {
            Route::get('/users',              [UserController::class, 'index']);
            Route::get('user/add',            [UserController::class, 'create']);
            Route::get('user/edit/{id}',      [UserController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:3,write'], function () {
            Route::post('user/store',         [UserController::class, 'store']);
            Route::post('user/update',        [UserController::class, 'update']);
            Route::post('user/delete',        [UserController::class, 'destroy']);
            Route::post('user/change-status', [UserController::class, 'changeStatus']);
        });

        // Admins (section 2)
        Route::group(['middleware' => 'permission:2'], function () {
            Route::get('/manage-admin',            [AdminController::class, 'index']);
            Route::get('manage-admin/add',         [AdminController::class, 'create']);
            Route::get('manage-admin/edit/{id}',   [AdminController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:2,write'], function () {
            Route::post('manage-admin/store',      [AdminController::class, 'store']);
            Route::post('manage-admin/update',     [AdminController::class, 'update']);
            Route::post('manage-admin/delete',     [AdminController::class, 'destroy']);
        });

        // Roles (section 6)
        Route::group(['middleware' => 'permission:6'], function () {
            Route::get('/roles',          [RolesController::class, 'index']);
            Route::get('roles/add',       [RolesController::class, 'create']);
            Route::get('roles/edit/{id}', [RolesController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:6,write'], function () {
            Route::post('roles/store',        [RolesController::class, 'store']);
            Route::post('roles/update',       [RolesController::class, 'update']);
            Route::post('roles/change-status',[RolesController::class, 'changeStatus']);
            Route::post('roles/delete',       [RolesController::class, 'destroy']);
        });

        // Permissions (section 2)
        Route::get('/permissions/{id}',                   [PermissionController::class, 'index'])->middleware('permission:2');
        Route::post('/permissions/update-permissions',    [PermissionController::class, 'updatePermissions'])->middleware('permission:2,write');

        // Orders (section 9)
        Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:9');

        // Stores (super admin only)
        Route::group(['middleware' => 'super.admin'], function () {
            Route::get('/stores',               [StoreController::class, 'index']);
            Route::get('stores/add',            [StoreController::class, 'create']);
            Route::post('stores/store',         [StoreController::class, 'store']);
            Route::get('stores/edit/{id}',      [StoreController::class, 'edit']);
            Route::post('stores/update',        [StoreController::class, 'update']);
            Route::post('stores/delete',        [StoreController::class, 'destroy']);
            Route::post('stores/change-status', [StoreController::class, 'changeStatus']);
        });

        // POS / Billing (section 8)
        Route::group(['middleware' => 'permission:8'], function () {
            Route::get('/pos',                  [PosController::class, 'index']);
            Route::get('pos/receipt/{id}',      [PosController::class, 'receipt']);
        });
        Route::group(['middleware' => 'permission:8,write'], function () {
            Route::post('pos/find-product',     [PosController::class, 'findProduct']);
            Route::get('pos/autocomplete',      [PosController::class, 'autocomplete']);
            Route::post('pos/checkout',         [PosController::class, 'checkout']);
        });

        // Tax Settings (section 3 – settings)
        Route::group(['middleware' => 'permission:3'], function () {
            Route::get('/tax-settings',             [TaxSettingController::class, 'index']);
            Route::get('tax-settings/add',          [TaxSettingController::class, 'create']);
            Route::get('tax-settings/edit/{id}',    [TaxSettingController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:3,write'], function () {
            Route::post('tax-settings/store',       [TaxSettingController::class, 'store']);
            Route::post('tax-settings/update',      [TaxSettingController::class, 'update']);
            Route::post('tax-settings/delete',      [TaxSettingController::class, 'destroy']);
            Route::post('tax-settings/set-default', [TaxSettingController::class, 'setDefault']);
        });

        // Products / Inventory (section 7)
        Route::group(['middleware' => 'permission:7'], function () {
            Route::get('/products',                 [ProductController::class, 'index']);
            Route::get('product/add',               [ProductController::class, 'create']);
            Route::get('product/edit/{id}',         [ProductController::class, 'edit']);
            Route::post('product/generate-barcode', [ProductController::class, 'generateBarcode']);
        });
        Route::group(['middleware' => 'permission:7,write'], function () {
            Route::post('product/store',            [ProductController::class, 'store']);
            Route::post('product/update',           [ProductController::class, 'update']);
            Route::post('product/delete',           [ProductController::class, 'destroy']);
            Route::post('product/change-status',    [ProductController::class, 'changeStatus']);
            Route::post('product/delete-image',     [ProductController::class, 'deleteImage']);
        });

        // Categories (section 10)
        Route::group(['middleware' => 'permission:10'], function () {
            Route::get('/categories',               [CategoryController::class, 'index']);
            Route::get('category/add',              [CategoryController::class, 'create']);
            Route::get('category/edit/{id}',        [CategoryController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:10,write'], function () {
            Route::post('category/store',           [CategoryController::class, 'store']);
            Route::post('category/update',          [CategoryController::class, 'update']);
            Route::post('category/delete',          [CategoryController::class, 'destroy']);
            Route::post('category/change-status',   [CategoryController::class, 'changeStatus']);
        });

        // Customers (section 11)
        Route::group(['middleware' => 'permission:11'], function () {
            Route::get('/customers',            [CustomerController::class, 'index']);
            Route::get('customer/add',          [CustomerController::class, 'create']);
            Route::get('customer/edit/{id}',    [CustomerController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:11,write'], function () {
            Route::post('customer/store',       [CustomerController::class, 'store']);
            Route::post('customer/update',      [CustomerController::class, 'update']);
            Route::post('customer/delete',      [CustomerController::class, 'destroy']);
        });

        // Suppliers (section 12)
        Route::group(['middleware' => 'permission:12'], function () {
            Route::get('/suppliers',                [SupplierController::class, 'index']);
            Route::get('supplier/add',              [SupplierController::class, 'create']);
            Route::get('supplier/edit/{id}',        [SupplierController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:12,write'], function () {
            Route::post('supplier/store',           [SupplierController::class, 'store']);
            Route::post('supplier/update',          [SupplierController::class, 'update']);
            Route::post('supplier/delete',          [SupplierController::class, 'destroy']);
            Route::post('supplier/change-status',   [SupplierController::class, 'changeStatus']);
        });

        // Purchases (section 13)
        Route::group(['middleware' => 'permission:13'], function () {
            Route::get('/purchases',            [PurchaseController::class, 'index']);
            Route::get('purchase/add',          [PurchaseController::class, 'create']);
            Route::get('purchase/view/{id}',    [PurchaseController::class, 'view']);
        });
        Route::group(['middleware' => 'permission:13,write'], function () {
            Route::post('purchase/store',       [PurchaseController::class, 'store']);
            Route::post('purchase/delete',      [PurchaseController::class, 'destroy']);
        });

        // Expenses (section 14)
        Route::group(['middleware' => 'permission:14'], function () {
            Route::get('/expenses',             [ExpenseController::class, 'index']);
            Route::get('expense/add',           [ExpenseController::class, 'create']);
            Route::get('expense/edit/{id}',     [ExpenseController::class, 'edit']);
        });
        Route::group(['middleware' => 'permission:14,write'], function () {
            Route::post('expense/store',        [ExpenseController::class, 'store']);
            Route::post('expense/update',       [ExpenseController::class, 'update']);
            Route::post('expense/delete',       [ExpenseController::class, 'destroy']);
        });

    });
});
