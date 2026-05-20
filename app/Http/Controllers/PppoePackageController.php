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

        return response()->json([
            'success' => true,
            'message' => 'PPPoE package created successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $package = PppoePackage::findOrFail($id);

        $rules = BandwidthRule::where(
            'is_active',
            true
        )->get();

        return response()->json([
            'package' => $package,
            'rules' => $rules
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $package = PppoePackage::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'validity_days' => 'required'
        ]);

        $package->update([
            'name' => $request->name,
            'price' => $request->price,
            'bandwidth_rule_id' => $request->bandwidth_rule_id,
            'mikrotik_profile' => $request->mikrotik_profile,
            'validity_days' => $request->validity_days
        ]);

        logActivity(
            'PPPoE Package Updated',
            'Updated PPPoE package: ' .
            $package->name
        );

        return response()->json([
            'success' => true,
            'message' => 'PPPoE package updated successfully'
        ]);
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
