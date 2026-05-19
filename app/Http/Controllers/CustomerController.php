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
        $customers = Customer::latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'admin.customers.index',
            compact('customers')
        );
    }

    /**
     * Create customer form
     */
    public function create()
    {
        $packages = Package::with('bandwidthRule')->get();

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

            'full_name'   => 'required',

            'phone'       => 'required',

            'package_id'  => 'required',

        ]);

        $package = Package::findOrFail(
            $request->package_id
        );

        Customer::create([

            'full_name'   => $request->full_name,

            'phone'       => $request->phone,

            'email'       => $request->email,

            'location'    => $request->location,

            'package_id'  => $package->id,

            'account_type'=> $request->account_type,

            'status'      => 'active',

            'expires_at'  => now()->addHours(
                $package->duration_hours
            ),

        ]);

        logActivity(

            'Customer Created',

            'Created customer: ' . $request->full_name

        );

        return redirect('/admin/customers')

            ->with(

                'success',

                'Customer created successfully'

            );
    }

    /**
     * Show customer
     */
    public function show($id)
    {
        $customer = Customer::with(
            'vouchers'
        )->findOrFail($id);

        return view(
            'admin.customers.show',
            compact('customer')
        );
    }
}
