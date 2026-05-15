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
use App\Http\Controllers\PaymentController;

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

        /**
         * DASHBOARD
         */

        Route::get('/', [

            DashboardController::class,
            'index'

        ]);

        /**
         * SUPER ADMIN ROUTES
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

            Route::get('/delete/{id}', [

                AdminUserController::class,
                'delete'

            ]); });
       

   

        /**
         * HOTSPOT
         */

        Route::prefix('hotspot')->group(function () {

            Route::get('/sessions', [

                VoucherController::class,
                'activeSessions'

            ]);

            Route::get('/disconnect/{id}', [

                VoucherController::class,
                'disconnect'

            ]);

            Route::get('/history', [

                VoucherController::class,
                'history'

            ]);
        });

        /**
         * VOUCHERS
         */

        Route::prefix('vouchers')->group(function () {

            Route::get('/', [

                VoucherController::class,
                'index'

            ]);

            Route::get('/sync', [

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

            Route::get('/delete/{id}', [

                VoucherController::class,
                'delete'

            ]);

            Route::get('/use/{id}', [

                VoucherController::class,
                'markUsed'

            ]);

            Route::get('/{id}', [

                VoucherController::class,
                'show'

            ]);
        });

        /**
         * PACKAGES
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

            Route::post('/store', [

                PackageController::class,
                'store'

            ]);
        });

        /**
         * CUSTOMERS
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

        /**
         * ACTIVITY LOGS
         */
Route::get('/logs', [

    ActivityLogController::class,
    'index'

]);
        /**
         * PAYMENTS
         */

        Route::prefix('payments')->group(function () {

            Route::get('/', [

                PaymentController::class,
                'index'

            ]);

            Route::get('/create', [

    PaymentController::class,
    'create'

]);

            Route::post('/store', [

                PaymentController::class,
                'store'

            ]);
        });
    });
    require __DIR__.'/auth.php';