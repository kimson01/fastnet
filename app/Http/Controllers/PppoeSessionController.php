<?php

namespace App\Http\Controllers;

use App\Services\MikroTikService;

class PppoeSessionController extends Controller
{
    public function index()
    {
        $mikrotik = new MikroTikService();

       $totalCustomers = \App\Models\Customer::count();
       $syncedCustomers = \App\Models\Customer::where(
    'mikrotik_synced',
    true
)->count();
       $expiredCustomers = \App\Models\Customer::where(
    'expires_at',
    '<',
    now()
)->count();

       $customers = \App\Models\Customer::with(
    'pppoePackage.bandwidthRule'
)->latest()
    ->paginate(20)
    ->withQueryString();

/*
|--------------------------------------------------------------------------
| ACTIVE USERS
|--------------------------------------------------------------------------
*/

$activeUsers = collect(

    $mikrotik->activePppoeUsers()

)->pluck('name')->toArray();

/*
|--------------------------------------------------------------------------
| PPP SECRETS
|--------------------------------------------------------------------------
*/

$secrets = collect(
    $mikrotik->pppoeSecrets()
);
        return view(
            'admin.pppoe.sessions.index',
            compact(

    'customers',

    'activeUsers',

    'secrets',

    'totalCustomers',

    'syncedCustomers',

    'expiredCustomers'

)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DISCONNECT USER
    |--------------------------------------------------------------------------
    */

    public function disconnect($id)
    {
        $mikrotik = new MikroTikService();

        $mikrotik->disconnectPppoeUser($id);

        return back()->with(
            'success',
            'PPPoE user disconnected successfully'
        );
    }
}
