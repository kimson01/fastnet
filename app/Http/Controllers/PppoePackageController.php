<?php

namespace App\Http\Controllers;

use App\Models\PppoePackage;
use App\Models\BandwidthRule;
use Illuminate\Http\Request;

class PppoePackageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $packages = PppoePackage::with(
            'bandwidthRule'
        )->latest()
            ->paginate(20)
            ->withQueryString();

        $rules = BandwidthRule::where(
            'is_active',
            true
        )->get();

        return view(
            'admin.pppoe.packages.index',
            compact(
                'packages',
                'rules'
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

            'name' => 'required',

            'price' => 'required',

            'validity_days' => 'required'

        ]);

        PppoePackage::create([

            'name' => $request->name,

            'price' => $request->price,

            'bandwidth_rule_id' => $request->bandwidth_rule_id,

            'mikrotik_profile' => $request->mikrotik_profile,

            'validity_days' => $request->validity_days,

            'is_active' => true

        ]);

        logActivity(
            'PPPoE Package Created',
            'Created PPPoE package: ' .
            $request->name
        );

        return back()->with(
            'success',
            'PPPoE package created successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $package = PppoePackage::findOrFail($id);

        $package->delete();

        logActivity(
            'PPPoE Package Deleted',
            'Deleted PPPoE package: ' .
            $package->name
        );

        return back()->with(
            'success',
            'PPPoE package deleted successfully'
        );
    }
}
