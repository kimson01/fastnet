<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MikrotikService;
use App\Models\Voucher;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVouchers = Voucher::count();

        $usedVouchers = Voucher::where('status', 'used')->count();

        $unusedVouchers = Voucher::where('status', 'unused')->count();

        $totalPackages = Package::count();

        $mikrotik = new MikroTikService();

        $activeUsers = $mikrotik->activeUsers();

        $activeSessions = count($activeUsers);

        return view('admin.dashboard.index', compact(
            'totalVouchers',
            'usedVouchers',
            'unusedVouchers',
            'totalPackages',
            'activeSessions',
            'activeUsers',
        ));
    }

    public function disconnect($id)
    {
        $mikrotik = new \App\Services\MikroTikService();

        $mikrotik->disconnectUser($id);

        return back()->with(
            'success',
            'User disconnected successfully'
        );
    }
}