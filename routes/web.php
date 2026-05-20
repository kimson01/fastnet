<?php

use Illuminate\Support\Facades\Route;

use RouterOS\Client;
use RouterOS\Config;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PppoeMonitorController;
use App\Http\Controllers\PppoeCustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PppoePackageController;
use App\Http\Controllers\PppoeSessionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BandwidthRuleController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ActivityLogController;
/*
|--------------------------------------------------------------------------
| MikroTik Test
|--------------------------------------------------------------------------
*/

Route::get('/mikrotik-test', function () {

    $config = new Config([

        'host' => '192.168.56.2',

        'user' => 'admin',

        'pass' => 'admin',

        'port' => 8728,
    ]);

    $client = new Client($config);

    return 'Connected to MikroTik successfully';
});

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::post(

    '/api/mpesa/callback',

    function () {

        return response()->json([

            'ResultCode' => 0,

            'ResultDesc' => 'Accepted'
        ]);
    }
);
Route::get('/packages', [
    CheckoutController::class,
    'index'
]);

Route::get('/checkout/{id}', [
    CheckoutController::class,
    'checkout'
]);
Route::get('/hotspot', [

    CheckoutController::class,
    'index'

]);
Route::get('/mpesa/stk', function () {

    try {

        $mpesa =
            new \App\Services\MpesaService();

        $response = $mpesa->stkPush(

            '254708374149',

            1
        );

        return response()->json($response);

    } catch (\Exception $e) {

        return response()->json([

            'error' =>
                $e->getMessage(),

            'line' =>
                $e->getLine(),

            'file' =>
                $e->getFile(),
        ]);
    }
});

Route::get('/mpesa/token', function () {

    $mpesa = new \App\Services\MpesaService();

    return $mpesa->getAccessToken();
});
Route::get('/voucher/generate/{id}', [
    VoucherController::class,
    'generate'
]);
Route::post('/hotspot/pay', [

    PaymentController::class,
    'hotspotPayment'

]);
/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])

    ->prefix('admin')

    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/', [

            DashboardController::class,
            'index'

        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN USERS
        |--------------------------------------------------------------------------
        */

        Route::middleware([

            'role:super_admin'

        ])

        ->prefix('users')

        ->group(function () {

            Route::get('/', [

                AdminUserController::class,
                'index'

            ]);

            Route::get('/create', [

                AdminUserController::class,
                'create'

            ]);

            Route::post('/store', [

                AdminUserController::class,
                'store'

            ]);

            Route::put('/update/{id}', [

                AdminUserController::class,
                'update'

            ]);

            Route::delete('/delete/{id}', [

                AdminUserController::class,
                'delete'

            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | BANDWIDTH RULES
        |--------------------------------------------------------------------------
        */

        Route::resource(

            'bandwidth-rules',

            BandwidthRuleController::class

        )->only([

            'index',
            'create',
            'store',
            'update',
            'destroy'

        ]);

        /*
        |--------------------------------------------------------------------------
        | HOTSPOT SESSIONS
        |--------------------------------------------------------------------------
        */

        Route::prefix('hotspot')->group(function () {

            Route::get('/sessions', [

                VoucherController::class,
                'activeSessions'

            ]);

            Route::post('/disconnect/{id}', [

                VoucherController::class,
                'disconnect'

            ]);

            Route::get('/history', [

                VoucherController::class,
                'history'

            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | HOTSPOT VOUCHERS
        |--------------------------------------------------------------------------
        */

        Route::prefix('vouchers')->group(function () {

            Route::get('/', [

                VoucherController::class,
                'index'

            ]);

            Route::post('/sync', [

                VoucherController::class,
                'syncUsedVouchers'

            ]);

            Route::get('/bulk', [

                VoucherController::class,
                'bulkForm'

            ]);

            Route::post('/bulk', [

                VoucherController::class,
                'bulkGenerate'

            ]);

            Route::get('/print/{id}', [

                VoucherController::class,
                'print'

            ]);

            Route::delete('/delete/{id}', [

                VoucherController::class,
                'delete'

            ]);

            Route::post('/use/{id}', [

                VoucherController::class,
                'markUsed'

            ]);

            Route::get('/{id}', [

                VoucherController::class,
                'show'

            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | HOTSPOT PACKAGES
        |--------------------------------------------------------------------------
        */

        Route::prefix('packages')->group(function () {

            Route::get('/', [

                PackageController::class,
                'index'

            ]);

            Route::get('/create', [

                PackageController::class,
                'create'

            ]);
Route::put(
    '/update/{id}',
    [PackageController::class, 'update']
);
            Route::post('/store', [

                PackageController::class,
                'store'

            ]);

            Route::delete('/delete/{id}', [

                PackageController::class,
                'delete'

            ]);
        });
Route::get('/settings', [

    SettingController::class,
    'index'

]);

Route::post('/settings', [

    SettingController::class,
    'store'

]);
        /*
        |--------------------------------------------------------------------------
        | HOTSPOT CUSTOMERS
        |--------------------------------------------------------------------------
        */

        Route::prefix('customers')->group(function () {

            Route::get('/', [

                CustomerController::class,
                'index'

            ]);

            Route::get('/create', [

                CustomerController::class,
                'create'

            ]);

            Route::post('/store', [

                CustomerController::class,
                'store'

            ]);

            Route::get('/{id}', [

                CustomerController::class,
                'show'

            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOGS
        |--------------------------------------------------------------------------
        */

        Route::get('/logs', [

            ActivityLogController::class,
            'index'

        ]);
Route::post('/settings/full-sync', [

    SettingController::class,
    'fullSync'

]);

Route::post('/settings/reconcile', [

    SettingController::class,
    'reconcile'

]);

Route::post('/settings/retry-syncs', [

    SettingController::class,
    'retrySyncs'

]);

Route::post('/settings/clear-cache', [

    SettingController::class,
    'clearCache'

]);
        /*
        |--------------------------------------------------------------------------
        | PAYMENTS
        |--------------------------------------------------------------------------
        */

        Route::prefix('payments')->group(function () {

            Route::get('/', [

                PaymentController::class,
                'index'

            ]);

            Route::post('/', [

                PaymentController::class,
                'store'

            ]);

            Route::get('/create', [

                PaymentController::class,
                'create'

            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | INVOICES
        |--------------------------------------------------------------------------
        */

        Route::prefix('invoices')->group(function () {

            Route::get('/', [

                InvoiceController::class,
                'index'

            ]);

            Route::get('/create', [

                InvoiceController::class,
                'create'

            ]);

            Route::post('/', [

                InvoiceController::class,
                'store'

            ]);

            Route::get('/{id}', [

                InvoiceController::class,
                'show'

            ]);

            Route::get('/{id}/edit', [

                InvoiceController::class,
                'edit'

            ]);

            Route::put('/{id}', [

                InvoiceController::class,
                'update'

            ]);

            Route::delete('/{id}', [

                InvoiceController::class,
                'destroy'

            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | PPPoE MONITOR
        |--------------------------------------------------------------------------
        */

        Route::get('/monitor', [

            PppoeMonitorController::class,
            'index'

        ]);

        /*
        |--------------------------------------------------------------------------
        | PPPoE ROUTES
        |--------------------------------------------------------------------------
        */

        Route::prefix('pppoe')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | PPPoE CUSTOMERS
            |--------------------------------------------------------------------------
            */

            Route::get('/customers', [

                PppoeCustomerController::class,
                'index'

            ]);

            Route::post('/customers', [

                PppoeCustomerController::class,
                'store'

            ]);

            Route::put('/customers/update/{id}', [

                PppoeCustomerController::class,
                'update'

            ]);

            Route::post('/customers/sync/{id}', [

                PppoeCustomerController::class,
                'sync'

            ]);

            Route::delete('/customers/delete/{id}', [

                PppoeCustomerController::class,
                'destroy'

            ]);

            Route::get('/customers/{id}', [

                PppoeCustomerController::class,
                'show'

            ]);

            /*
            |--------------------------------------------------------------------------
            | PPPoE PACKAGES
            |--------------------------------------------------------------------------
            */

            Route::get('/packages', [

                PppoePackageController::class,
                'index'

            ]);

            Route::post('/packages', [

                PppoePackageController::class,
                'store'

            ]);

            Route::get('/packages/{id}/edit', [

                PppoePackageController::class,
                'edit'

            ]);

            Route::put('/packages/{id}', [

                PppoePackageController::class,
                'update'

            ]);

            Route::delete('/packages/delete/{id}', [

                PppoePackageController::class,
                'destroy'

            ]);

            /*
            |--------------------------------------------------------------------------
            | PPPoE SESSIONS
            |--------------------------------------------------------------------------
            */

            Route::get('/sessions', [

                PppoeSessionController::class,
                'index'

            ]);

            Route::post('/sessions/disconnect/{id}', [

                PppoeSessionController::class,
                'disconnect'

            ]);
        });
    });

require __DIR__.'/auth.php';
