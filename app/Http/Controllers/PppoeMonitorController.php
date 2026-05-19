<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\MikroTikService;

class PppoeMonitorController extends Controller
{
    public function index()
    {
        $customers = Customer::with(
            'pppoePackage.bandwidthRule'
        )->latest()
            ->paginate(20)
            ->withQueryString();

        $mikrotik = new MikroTikService();

        /*
        |--------------------------------------------------------------------------
        | GET PPP SECRETS
        |--------------------------------------------------------------------------
        */

        $secrets = collect(
            $mikrotik->pppoeSecrets()
        );

        /*
        |--------------------------------------------------------------------------
        | ACTIVE USERS
        |--------------------------------------------------------------------------
        */

        $activeUsers = collect(
            $mikrotik->activePppoeUsers()
        )->pluck('name')->toArray();

        return view(

            'admin.pppoe.monitor.index',

            compact(

                'customers',
                'secrets',
                'activeUsers'

            )

        );
    }
}
