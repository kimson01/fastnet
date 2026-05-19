<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Voucher;

use Illuminate\Http\Request;

use App\Services\MikroTikService;
use Illuminate\Support\Str;
class VoucherController extends Controller
{
    protected int $perPage = 20;

   public function generate($id)
{
    $package = Package::findOrFail($id);
/*
|--------------------------------------------------------------------------
| SYSTEM GUARD
|--------------------------------------------------------------------------
*/

if (
    setting(
        'disable_voucher_generation'
    )
)
{
    return back()->with(

        'error',

        'Voucher generation disabled by system administrator'

    );
}
    /**
     * Generate voucher code
     */
    $code = 'FAST' .
    strtoupper(Str::random(6));
    /**
     * Convert duration for MikroTik
     *
     * Example:
     * 1  => 1h
     * 24 => 24h
     */
    $duration =
        $package->duration_hours . 'h';

    /**
     * Save voucher
     */
   $voucher = Voucher::create([

    'package_id' => $package->id,

    'customer_id' => request('customer_id'),

    'code' => $code,

    'status' => 'unused',

    'expires_at' => now()->addHours(
        $package->duration_hours
    ),
]);
    /**
     * Push voucher to MikroTik
     */
    $mikrotik = new MikroTikService();

    $response = $mikrotik->createVoucher(

        $code,

        $package->mikrotik_profile,

        $duration
    );
logActivity(

    'Voucher Generated',

    'Generated voucher: ' . $code
);
    return view(
        'vouchers.success',
        compact('voucher')
    );
}
public function print($id)
{
    $voucher = Voucher::with('package')
        ->findOrFail($id);

    return view(
        'admin.vouchers.print',
        compact('voucher')
    );
}



      
public function index()
{
    $mikrotik = new MikroTikService();

    $activeUsers = $mikrotik->activeUsers();

    /**
     * Convert active users into array
     */
    $onlineUsers = collect(
        $activeUsers
    )->pluck('user')->toArray();

    $totalVouchers = Voucher::count();

    $vouchers = Voucher::with('package')
        ->latest()
        ->paginate(20)
        ->withQueryString();

    return view(
        'admin.vouchers.index',
        compact(
            'vouchers',
            'onlineUsers',
            'totalVouchers'
        )
    );
}
public function show($id)
{
    $voucher = Voucher::findOrFail($id);

    return view('admin.vouchers.show', compact('voucher'));
}
public function delete($id)
{
    $voucher = Voucher::findOrFail($id);

    $voucher->delete();

    return back()->with('success', 'Voucher deleted successfully');
}
public function markUsed($id)
{
    $voucher = Voucher::findOrFail($id);

    $voucher->update([
        'status' => 'used',
        'used_at' => now(),
    ]);

    return back()->with('success', 'Voucher marked as used');
}
public function syncUsedVouchers()
{
    $mikrotik = new MikroTikService();

    $activeUsers = $mikrotik->activeUsers();

    foreach($activeUsers as $user)
    {
        $voucher = Voucher::where(
            'code',
            $user['user']
        )->first();

        if($voucher && $voucher->status == 'unused')
        {
            $voucher->update([

                'status' => 'used',

                'used_at' => now(),
            ]);
        }
    }

    return back()->with(
        'success',
        'Vouchers synced successfully'
    );
}
public function activeSessions()
{
    $mikrotik = new MikroTikService();

    $sessions = $mikrotik->activeUsers();

    /**
     * Dashboard summaries
     */
usort($sessions, function ($a, $b) {

    $aTotal =
        ($a['bytes-in'] ?? 0)
        +
        ($a['bytes-out'] ?? 0);

    $bTotal =
        ($b['bytes-in'] ?? 0)
        +
        ($b['bytes-out'] ?? 0);

    return $bTotal <=> $aTotal;
});
    $totalUsers = count($sessions);

    $totalDownload = 0;

    $totalUpload = 0;

    foreach($sessions as $session)
    {
        $totalDownload +=
            $session['bytes-out'] ?? 0;

        $totalUpload +=
            $session['bytes-in'] ?? 0;
    }

    $totalTraffic =
        $totalDownload + $totalUpload;

    $page = request()->integer(
        'page',
        1
    );

    $sessionCollection = collect($sessions)->values();

    $sessions = new \Illuminate\Pagination\LengthAwarePaginator(
        $sessionCollection->forPage(
            $page,
            $this->perPage
        )->values(),
        $sessionCollection->count(),
        $this->perPage,
        $page,
        [
            'path' => request()->url(),
            'query' => request()->query(),
        ]
    );

    return view(
    'admin.hotspot.sessions',
    compact(
        'sessions',
        'totalUsers',
        'totalDownload',
        'totalUpload',
        'totalTraffic'
    )
);
}
public function disconnect($id)
{
    $mikrotik = new MikroTikService();

    $mikrotik->disconnectUser($id);

    return back()->with(
        'success',
        'User disconnected successfully'
    );
}
public function bulkForm()
{
    $packages = Package::all();

    return view(
        'admin.vouchers.bulk',
        compact('packages')
    );
}
public function bulkGenerate(Request $request)
{
    $package = Package::findOrFail(
        $request->package_id
    );

    $mikrotik = new MikroTikService();

    $duration =
        $package->duration_hours . 'h';

    for($i = 0; $i < $request->quantity; $i++)
    {
        $code =
            'FAST' .
            strtoupper(Str::random(6));

        Voucher::create([

            'package_id' => $package->id,

            'code' => $code,

            'status' => 'unused',

            'expires_at' => now()
                ->addHours(
                    $package->duration_hours
                ),
        ]);

        $response = $mikrotik->createVoucher(

    $code,

    $package->mikrotik_profile,

    $duration
);
    }
$response = $mikrotik->createVoucher(

    $code,

    $package->mikrotik_profile,

    $duration
);
logActivity(

    'Bulk Voucher Generated',

    'Generated voucher: ' . $code
);
    return back()->with(
        'success',
        'Bulk vouchers generated successfully'
    );
}
public function history()
{
    $histories =
        \App\Models\SessionHistory::latest()
        ->paginate(20)
        ->withQueryString();

    return view(
        'admin.vouchers.history',
        compact('histories')
    );
}
}
