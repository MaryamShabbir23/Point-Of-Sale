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

Route::get('/', fn() => redirect('admin/login'));

Route::prefix('admin')
    ->namespace('App\Http\Controllers\Admin')
    ->group(function () {

    Route::match(['get', 'post'], 'login', [AdminController::class, 'login']);

    // License management routes – require admin auth but bypass license.check
    // so the admin can access this page even when the license is invalid.
    Route::group(['middleware' => ['admin']], function () {
        Route::get('license',                    [LicenseController::class, 'index']);
        Route::post('license/activate',          [LicenseController::class, 'activate']);
        Route::post('license/regenerate',        [LicenseController::class, 'regenerate']);
        Route::post('license/export-token',      [LicenseController::class, 'exportToken']);
    });

    // Store switcher – super admin only, no license gate needed
    Route::get('switch-store/{storeId}', [StoreController::class, 'switchStore'])->middleware('admin');

    // All other authenticated routes – protected by license.check
    Route::group(['middleware' => ['admin', 'device.check', 'license.check']], function () {

        Route::get('dashboard', [AdminController::class, 'dashboard']);
        Route::match(['get', 'post'], 'update-password', [AdminController::class, 'updatePassword']);
        Route::match(['get', 'post'], 'update-admin-details', [AdminController::class, 'updateAdminDetails']);
        Route::post('check-current-password', [AdminController::class, 'checkCurrentPassword']);
        Route::get('logout', [AdminController::class, 'logout']);

        // Users
        Route::get('/users', [UserController::class, 'index']);
        Route::post('user/change-status', [UserController::class, 'changeStatus']);
        Route::get('user/add', [UserController::class, 'create']);
        Route::post('user/store', [UserController::class, 'store']);
        Route::get('user/edit/{id}', [UserController::class, 'edit']);
        Route::post('user/update', [UserController::class, 'update']);
        Route::post('user/delete', [UserController::class, 'destroy']);

        // Admins
        Route::get('/manage-admin', [AdminController::class, 'index']);
        Route::get('manage-admin/add', [AdminController::class, 'create']);
        Route::post('manage-admin/store', [AdminController::class, 'store']);
        Route::get('manage-admin/edit/{id}', [AdminController::class, 'edit']);
        Route::post('manage-admin/update', [AdminController::class, 'update']);
        Route::post('manage-admin/delete', [AdminController::class, 'destroy']);

        // Roles
        Route::get('/roles', [RolesController::class, 'index']);
        Route::get('roles/add', [RolesController::class, 'create']);
        Route::post('roles/store', [RolesController::class, 'store']);
        Route::get('roles/edit/{id}', [RolesController::class, 'edit']);
        Route::post('roles/update', [RolesController::class, 'update']);
        Route::post('roles/change-status', [RolesController::class, 'changeStatus']);
        Route::post('roles/delete', [RolesController::class, 'destroy']);

        // Permissions
        Route::get('/permissions/{id}', [PermissionController::class, 'index']);
        Route::post('/permissions/update-permissions', [PermissionController::class, 'updatePermissions']);

        // Orders
        Route::get('/orders', [OrderController::class, 'index']);

        // Stores (super admin only – enforced in controller)
        Route::get('/stores',                    [StoreController::class, 'index']);
        Route::get('stores/add',                 [StoreController::class, 'create']);
        Route::post('stores/store',              [StoreController::class, 'store']);
        Route::get('stores/edit/{id}',           [StoreController::class, 'edit']);
        Route::post('stores/update',             [StoreController::class, 'update']);
        Route::post('stores/delete',             [StoreController::class, 'destroy']);
        Route::post('stores/change-status',      [StoreController::class, 'changeStatus']);

        // POS / Billing
        Route::get('/pos', [PosController::class, 'index']);
        Route::post('pos/find-product', [PosController::class, 'findProduct']);
        Route::get('pos/autocomplete', [PosController::class, 'autocomplete']);
        Route::post('pos/checkout', [PosController::class, 'checkout']);
        Route::get('pos/receipt/{id}', [PosController::class, 'receipt']);

        // Products / Inventory
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('product/add', [ProductController::class, 'create']);
        Route::post('product/store', [ProductController::class, 'store']);
        Route::get('product/edit/{id}', [ProductController::class, 'edit']);
        Route::post('product/update', [ProductController::class, 'update']);
        Route::post('product/delete', [ProductController::class, 'destroy']);
        Route::post('product/change-status', [ProductController::class, 'changeStatus']);
        Route::post('product/generate-barcode', [ProductController::class, 'generateBarcode']);
        Route::post('product/delete-image',     [ProductController::class, 'deleteImage']);
    });
});

