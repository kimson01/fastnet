<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BandwidthRule;
use Illuminate\Http\Request;

use App\Models\Package;

class PackageController extends Controller
{
   public function index()
{
    $totalPackages = Package::count();
    $packagesWithRules = Package::whereNotNull(
        'bandwidth_rule_id'
    )->count();

    $packages = Package::with(
        'bandwidthRule'
    )->latest()
        ->paginate(20)
        ->withQueryString();

    $bandwidthRules = BandwidthRule::all();

    return view(
        'admin.packages.index',
        compact(
            'packages',
            'bandwidthRules',
            'totalPackages',
            'packagesWithRules'
        )
    );
}

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'speed' => 'required',
            'duration_hours' => 'required',
            'mikrotik_profile' => 'required',
        ]);

        Package::create($request->all());

        return redirect('/admin/packages')
            ->with('success', 'Package created successfully');
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'speed' => 'required',
            'duration_hours' => 'required',
            'mikrotik_profile' => 'required',
        ]);

        $package->update($request->only([
            'name',
            'price',
            'speed',
            'duration_hours',
            'mikrotik_profile',
            'bandwidth_rule_id',
        ]));

        logActivity(
            'Package Updated',
            'Updated package: ' . $package->name
        );

        return back()->with(
            'success',
            'Package updated successfully'
        );
    }

    public function delete($id)
    {
        $package = Package::findOrFail($id);

        $package->delete();

        logActivity(
            'Package Deleted',
            'Deleted package: ' . $package->name
        );

        return back()->with(
            'success',
            'Package deleted successfully'
        );
    }
}
