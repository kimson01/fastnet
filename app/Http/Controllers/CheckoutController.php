<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Customer;

class CheckoutController extends Controller
{
public function index()
{
    $packages = Package::latest()
        ->paginate(12)
        ->withQueryString();

    return view(

        'hotspot.index',

        compact('packages')
    );
}
}
