<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Payment;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Voucher;
use App\Services\MikroTikService;
class PaymentController extends Controller
{
    /**
     * Payment list
     */
    public function index()
    {
        $payments = Payment::latest()->get();

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    /**
     * Payment form
     */
    public function create()
{
    $customers = Customer::all();

    $packages = Package::all();

    return view(

        'admin.payments.create',

        compact(

            'customers',

            'packages'
        )
    );
}

    /**
     * Store payment
     */
  public function store(Request $request)
{
    /**
     * VALIDATION
     */

    $request->validate([

        'package_id' =>
            'required|exists:packages,id',

        'payment_method' =>
            'required',

    ]);

    /**
     * GET PACKAGE
     */

    $package = Package::findOrFail(
        $request->package_id
    );

    /**
     * GENERATE VOUCHER CODE
     */

    $code = 'FAST' .
        strtoupper(substr(uniqid(), -6));

    /**
     * DURATION
     */

    $duration =
        $package->duration_hours . 'h';

    /**
     * GENERATE TRANSACTION CODE
     */

    $transactionCode =

        $request->transaction_code

        ??

        'TXN' . strtoupper(substr(uniqid(), -6));

    /**
     * CREATE VOUCHER
     */

    $voucher = Voucher::create([

        'customer_id' =>
            $request->customer_id,

        'package_id' =>
            $package->id,

        'code' =>
            $code,

        'status' =>
            'unused',

        'expires_at' =>
            now()->addHours(
                $package->duration_hours
            ),
    ]);

    /**
     * PUSH TO MIKROTIK
     */

    $mikrotik = new MikroTikService();

    $mikrotik->createVoucher(

        $code,

        $package->mikrotik_profile,

        $duration
    );

    /**
     * CREATE PAYMENT
     */

    $payment = Payment::create([

        'customer_id' =>
            $request->customer_id,

        'package_id' =>
            $package->id,

        'voucher_id' =>
            $voucher->id,

        'amount' =>
            $package->price,

        'payment_method' =>
            $request->payment_method,

        'transaction_code' =>
            $transactionCode,

        'status' =>
            'completed',
    ]);

    /**
     * OPTIONAL:
     * SAVE M-PESA TRANSACTION
     */

    if(
        $request->payment_method == 'mpesa'
    )
    {
        \App\Models\MpesaTransaction::create([

            'phone' =>
                $request->phone,

            'transaction_code' =>
                $transactionCode,

            'amount' =>
                $package->price,

            'package_id' =>
                $package->id,

            'voucher_id' =>
                $voucher->id,

            'status' =>
                'completed',
        ]);
    }

    /**
     * ACTIVITY LOG
     */

    logActivity(

        'Payment Recorded',

        'Generated voucher: ' . $code
    );

    return redirect(

        '/admin/payments'

    )->with(

        'success',

        'Payment processed successfully'
    );
}
public function hotspotPayment(Request $request)
{
    /**
     * VALIDATE
     */

    $request->validate([

        'package_id' =>
            'required|exists:packages,id',

        'phone' =>
            'required',
    ]);

    /**
     * GET PACKAGE
     */

    $package = Package::findOrFail(
        $request->package_id
    );

    /**
     * GENERATE VOUCHER
     */

    $code = 'FAST' .

        strtoupper(substr(uniqid(), -6));

    /**
     * DURATION
     */

    $duration =
        $package->duration_hours . 'h';

    /**
     * CREATE VOUCHER
     */

    $voucher = Voucher::create([

        'package_id' =>
            $package->id,

        'code' =>
            $code,

        'status' =>
            'unused',

        'expires_at' =>
            now()->addHours(
                $package->duration_hours
            ),
    ]);

    /**
     * PUSH TO MIKROTIK
     */

    $mikrotik = new MikroTikService();

    $mikrotik->createVoucher(

        $code,

        $package->mikrotik_profile,

        $duration
    );

    /**
     * CREATE PAYMENT
     */

    Payment::create([

        'package_id' =>
            $package->id,

        'voucher_id' =>
            $voucher->id,

        'amount' =>
            $package->price,

        'payment_method' =>
            'mpesa',

        'transaction_code' =>
            'SIM' .
            strtoupper(substr(uniqid(), -6)),

        'status' =>
            'completed',
    ]);

    /**
     * LOG
     */

    logActivity(

        'Hotspot Payment',

        'Generated hotspot voucher: ' . $code
    );

    /**
     * RESPONSE
     */

    return response()->json([

        'success' => true,

        'voucher' => $code,

        'username' => $code,

        'password' => $code,
    ]);
}
}