<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Customer;
use App\Models\Package;

class CustomerController extends Controller
{
    /**
     * Customer list
     */
    public function index()
    {
        $customers = Customer::latest()->get();

        return view(
            'admin.customers.index',
            compact('customers')
        );
    }

    /**
     * Create form
     */
    public function create()
    {
        $packages = Package::all();

        return view(
            'admin.customers.create',
            compact('packages')
        );
    }

    /**
     * Store customer
     */
    public function store(Request $request)
    {
        $request->validate([

            'full_name' => 'required',

            'phone' => 'required',

            'package_id' => 'required',

        ]);

        $package = Package::findOrFail(
            $request->package_id
        );

        Customer::create([

            'full_name' => $request->full_name,

            'phone' => $request->phone,

            'email' => $request->email,

            'location' => $request->location,

            'package_id' => $package->id,

            'account_type' => $request->account_type,

            'status' => 'active',

            'expires_at' => now()->addHours(
                $package->duration_hours
            ),
        ]);
logActivity(

    'Customer Created',

    'Created customer: ' . $request->name
);
        return redirect('/admin/customers')
            ->with(
                'success',
                'Customer created successfully'
            );
    }
    public function show($id)
{
    $customer = \App\Models\Customer::with(
        'vouchers'
    )->findOrFail($id);

    return view(
        'admin.customers.show',
        compact('customer')
    );
}
}