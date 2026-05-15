<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->get();

        return view('admin.packages.index', compact('packages'));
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
}