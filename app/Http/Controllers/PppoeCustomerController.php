<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PppoePackage;
use Illuminate\Http\Request;

class PppoeCustomerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('pppoe_active', true)->count();
        $syncedCustomers = Customer::where('mikrotik_synced', true)->count();
        $expiredCustomers = Customer::where('expires_at', '<', now())->count();

        $customers = Customer::with(
            'pppoePackage.bandwidthRule'
        )->latest()
            ->paginate(20)
            ->withQueryString();

        $packages = PppoePackage::all();

        return view(
            'admin.pppoe.customers.index',
            compact(
                'customers',
                'packages',
                'totalCustomers',
                'activeCustomers',
                'syncedCustomers',
                'expiredCustomers'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'full_name' => 'required',

            'phone' => 'required',

            'username' => 'required',

            'password' => 'required',

            'pppoe_package_id' => 'required'

        ]);

        $package = PppoePackage::findOrFail(
            $request->pppoe_package_id
        );

       $customer = Customer::create([

    'full_name' => $request->full_name,

    'phone' => $request->phone,

    'email' => $request->email,

    'location' => $request->location,

    'username' => $request->username,

    'password' => $request->password,

    'router_name' => $request->router_name,

    'pppoe_package_id' => $package->id,

    'status' => 'active',

    'pppoe_active' => true,

    'mikrotik_synced' => false,

    'expires_at' => now()->addDays(
        $package->validity_days
    )

]);

/*
|--------------------------------------------------------------------------
| PUSH TO MIKROTIK
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| BACKGROUND MIKROTIK SYNC
|--------------------------------------------------------------------------
*/

\App\Jobs\SyncPppoeCustomerJob::dispatch(
    $customer
);
    $customer->update([

        'mikrotik_synced' => true

    ]);


        logActivity(
            'PPPoE Customer Created',
            'Created PPPoE customer: ' .
            $request->full_name
        );

        return back()->with(
            'success',
            'PPPoE customer created successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        $customer->delete();

        logActivity(
            'PPPoE Customer Deleted',
            'Deleted PPPoE customer: ' .
            $customer->full_name
        );

        return back()->with(
            'success',
            'Customer deleted successfully'
        );
    }
    public function update(Request $request, $id)
{
    $customer = Customer::findOrFail($id);

    $customer->update([

        'full_name' => $request->full_name,

        'phone' => $request->phone,

        'username' => $request->username,

        'password' => $request->password

    ]);

    return back()->with(

        'success',

        'Customer updated successfully'

    );
}

public function sync($id)
{
    $customer = Customer::findOrFail($id);

    $customer->update([

        'mikrotik_synced' => false,

        'sync_status' => 'pending',

        'sync_error' => null

    ]);

    \App\Jobs\SyncPppoeCustomerJob::dispatch(
        $customer
    );

    logActivity(
        'PPPoE Customer Sync Queued',
        'Queued MikroTik sync for: ' .
        $customer->full_name
    );

    return back()->with(

        'success',

        'PPPoE customer sync queued successfully'

    );
}

public function show($id)
{
    $customer = Customer::with([
        'pppoePackage.bandwidthRule',
        'invoices' => function ($query) {
            $query->latest();
        }
    ])->findOrFail($id);

    return view(
        'admin.pppoe.customers.show',
        compact('customer')
    );
}
}
