<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
class SettingController extends Controller
{
    public function index()
    {
        $failedCustomers = \App\Models\Customer::where(
    'sync_status',
    'failed'
)->count();

$failedVouchers = \App\Models\Voucher::where(
    'sync_status',
    'failed'
)->count();

$pendingCustomers = \App\Models\Customer::where(
    'mikrotik_synced',
    false
)->count();

$pendingVouchers = \App\Models\Voucher::where(
    'mikrotik_synced',
    false
)->count();

$totalCustomers = \App\Models\Customer::count();

$totalVouchers = \App\Models\Voucher::count();

$routerOnline = app(
    \App\Services\MikroTikService::class
)->connected();

return view(

    'admin.settings.index',

    compact(

        'failedCustomers',

        'failedVouchers',

        'pendingCustomers',

        'pendingVouchers',

        'totalCustomers',

        'totalVouchers',

        'routerOnline'

    )

);
    }

    public function store(Request $request)
    {
        foreach($request->except('_token') as $key => $value)
        {
            Setting::updateOrCreate(

                ['key' => $key],

                ['value' => $value]

            );
        }

        return back()->with(

            'success',

            'Settings updated successfully'

        );
    }
    /*
|--------------------------------------------------------------------------
| FULL SYNC
|--------------------------------------------------------------------------
*/

public function fullSync()
{
    Artisan::call(
         'fastnet:retry-failed-syncs'
    );

    return back()->with(

        'success',

        'Full sync completed'

    );
}

/*
|--------------------------------------------------------------------------
| RECONCILE
|--------------------------------------------------------------------------
*/

public function reconcile()
{
    Artisan::call(
        'fastnet:reconcile-router'
    );

    return back()->with(

        'success',

        'Router reconciliation completed'

    );
}

/*
|--------------------------------------------------------------------------
| RETRY FAILED
|--------------------------------------------------------------------------
*/

public function retrySyncs()
{
    Artisan::call(
        'fastnet:retry-failed-syncs'
    );

    return back()->with(

        'success',

        'Retry syncs triggered'

    );
}

/*
|--------------------------------------------------------------------------
| CLEAR CACHE
|--------------------------------------------------------------------------
*/

public function clearCache()
{
    Artisan::call(
        'optimize:clear'
    );

    return back()->with(

        'success',

        'System cache cleared'

    );
}
}