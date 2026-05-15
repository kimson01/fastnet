<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Package;
use App\Models\Payment;
use App\Models\Voucher;
use App\Models\Customer;
use App\Models\MpesaTransaction;

use App\Services\MikroTikService;

class MpesaController extends Controller
{
    /**
     * SIMULATED PAYMENT PAGE
     */

    public function index()
    {
        $packages = Package::all();

        return view(
            'mpesa.index',
            compact('packages')
        );
    }

    /**
     * SIMULATE PAYMENT
     */

    public function simulate(Request $request)
    {
        /**
         * GET PACKAGE
         */

        $package = Package::findOrFail(
            $request->package_id
        );

        /**
         * GENERATE TRANSACTION CODE
         */

        $transactionCode =
            'SIM' . strtoupper(substr(uniqid(), -6));

        /**
         * GENERATE VOUCHER
         */

        $voucherCode =
            'FAST' . strtoupper(substr(uniqid(), -6));

        $duration =
            $package->duration_hours . 'h';

        /**
         * CREATE VOUCHER
         */

        $voucher = Voucher::create([

            'package_id' =>
                $package->id,

            'code' =>
                $voucherCode,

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

            $voucherCode,

            $package->mikrotik_profile,

            $duration
        );

        /**
         * CREATE TRANSACTION
         */

        $transaction = MpesaTransaction::create([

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

        /**
         * CREATE PAYMENT RECORD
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
                $transactionCode,

            'status' =>
                'completed',
        ]);

        /**
         * LOG
         */

        logActivity(

            'M-Pesa Payment',

            'Simulated M-Pesa payment: ' . $transactionCode
        );

        return view(
            'mpesa.success',
            compact(
                'voucher',
                'transaction',
                'package'
            )
        );
    }
}