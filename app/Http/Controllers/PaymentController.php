<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Voucher;
use App\Services\MikroTikService;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentController extends Controller
{
    /**
     * Payment list
     */
    public function index()
    {
        $totalPayments = Payment::count();
        $totalRevenue = Payment::sum('amount');
        $mpesaPayments = Payment::where('payment_method', 'mpesa')->count();

        $payments = Payment::with([

            'customer',
            'package',
            'voucher',
            'invoice'

        ])->latest()
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | MODAL DATA
        |--------------------------------------------------------------------------
        */

        $customers = Customer::all();

        $packages = Package::all();

        return view(

            'admin.payments.index',

            compact(

                'payments',
                'customers',
                'packages',
                'totalPayments',
                'totalRevenue',
                'mpesaPayments'

            )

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
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'customer_id' =>
                'nullable|exists:customers,id',

            'package_id' =>
                'required|exists:packages,id',

            'amount' =>
                'required|numeric|min:0',

            'payment_method' =>
                'required',

            'status' =>
                'nullable|in:pending,completed,failed,reversed,refunded,paid',

            'invoice_id' =>
                'nullable|exists:invoices,id',

        ]);

        $package = Package::findOrFail(
            $request->package_id
        );

        $transactionCode = $this->transactionCodeFromRequest(
            $request,
            'TXN'
        );

        if (
            Payment::where(
                'transaction_code',
                $transactionCode
            )->exists()
        ) {
            logActivity(
                'Duplicate Payment Attempt',
                'Duplicate transaction code rejected: ' . $transactionCode
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'This transaction has already been processed.'
                );
        }

        DB::beginTransaction();

        try {
            $payment = Payment::create([

                'customer_id' =>
                    $request->customer_id,

                'package_id' =>
                    $package->id,

                'amount' =>
                    $request->amount,

                'payment_method' =>
                    $request->payment_method,

                'transaction_code' =>
                    $transactionCode,

                'status' =>
                    $this->normalizePaymentStatus(
                        $request->status,
                        'completed'
                    ),

                'invoice_id' =>
                    $request->invoice_id,
            ]);

            // If this is a PPPoE customer payment with an invoice, mark invoice as paid
            if ($request->invoice_id && $payment->status === Payment::STATUS_COMPLETED) {
                $invoice = Invoice::find($request->invoice_id);
                if ($invoice && $invoice->status !== Invoice::STATUS_PAID) {
                    $invoice->markAsPaid();
                    logActivity(
                        'Invoice Paid',
                        'Invoice ' . $invoice->invoice_number . ' marked as paid'
                    );
                }
            }

            // Only create voucher for hotspot payments (non-PPPoE)
            if (!$request->invoice_id) {
                $code = $this->generateVoucherCode();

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

                    'mikrotik_synced' =>
                        false,

                    'sync_status' =>
                        'pending',

                    'sync_error' =>
                        null,
                ]);

                $payment->update(['voucher_id' => $voucher->id]);

                if (
                    $request->payment_method == 'mpesa'
                ) {
                    MpesaTransaction::create([

                        'phone' =>
                            optional($payment->customer)->phone,

                        'transaction_code' =>
                            $transactionCode,

                        'amount' =>
                            $request->amount,

                        'package_id' =>
                            $package->id,

                        'voucher_id' =>
                            $voucher->id,

                        'status' =>
                            'completed',
                    ]);
                }

                $this->syncVoucherToMikroTik(
                    $voucher,
                    $package
                );

                logActivity(

                    'Payment Recorded',

                    'Generated voucher: ' . $code
                );
            } else {
                logActivity(
                    'PPPoE Payment Recorded',
                    'Payment recorded for invoice: ' . optional(Invoice::find($request->invoice_id))->invoice_number
                );
            }

            DB::commit();

            return redirect(

                '/admin/payments'

            )->with(

                'success',

                'Payment processed successfully'
            );
        } catch (QueryException $e) {
            DB::rollBack();

            if (
                $this->isDuplicateTransactionException($e)
            ) {
                $this->logPaymentFailure(
                    'Duplicate Payment Attempt',
                    'Duplicate transaction code rejected by database: ' .
                    $transactionCode
                );

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This transaction has already been processed.'
                    );
            }

            $this->logPaymentFailure(
                'Payment Failed',
                'Payment rollback for transaction ' .
                $transactionCode .
                ': ' .
                $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Payment could not be processed. Please try again.'
                );
        } catch (Exception $e) {
            DB::rollBack();

            $this->logPaymentFailure(
                'Payment Failed',
                'Payment rollback for transaction ' .
                $transactionCode .
                ': ' .
                $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Payment could not be processed. Please try again.'
                );
        }
    }

    public function hotspotPayment(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'package_id' =>
                'required|exists:packages,id',

            'phone' =>
                'required',
        ]);

        $package = Package::findOrFail(
            $request->package_id
        );

        $transactionCode = $this->transactionCodeFromRequest(
            $request,
            'SIM'
        );

        if (
            Payment::where(
                'transaction_code',
                $transactionCode
            )->exists()
        ) {
            logActivity(
                'Duplicate Hotspot Payment Attempt',
                'Duplicate transaction code rejected: ' . $transactionCode
            );

            return response()->json([

                'success' =>
                    false,

                'message' =>
                    'This transaction has already been processed.',

            ], 409);
        }

        DB::beginTransaction();

        try {
            $code = $this->generateVoucherCode();

            $voucher = Voucher::create([

                'package_id' =>
                    $package->id,

                'phone' =>
                    $request->phone,

                'code' =>
                    $code,

                'status' =>
                    'unused',

                'expires_at' =>
                    now()->addHours(
                        $package->duration_hours
                    ),

                'mikrotik_synced' =>
                    false,

                'sync_status' =>
                    'pending',

                'sync_error' =>
                    null,
            ]);

            $payment = Payment::create([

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

            // Hotspot vouchers do not create invoices - they are prepaid access

            $this->syncVoucherToMikroTik(
                $voucher,
                $package
            );

            logActivity(

                'Hotspot Payment',

                'Generated hotspot voucher: ' . $code
            );

            DB::commit();

            return response()->json([

                'success' =>
                    true,

                'voucher' =>
                    $code,

                'username' =>
                    $code,

                'password' =>
                    $code,
            ]);
        } catch (QueryException $e) {
            DB::rollBack();

            if (
                $this->isDuplicateTransactionException($e)
            ) {
                $this->logPaymentFailure(
                    'Duplicate Hotspot Payment Attempt',
                    'Duplicate transaction code rejected by database: ' .
                    $transactionCode
                );

                return response()->json([

                    'success' =>
                        false,

                    'message' =>
                        'This transaction has already been processed.',

                ], 409);
            }

            $this->logPaymentFailure(
                'Hotspot Payment Failed',
                'Hotspot payment rollback for transaction ' .
                $transactionCode .
                ': ' .
                $e->getMessage()
            );

            return response()->json([

                'success' =>
                    false,

                'message' =>
                    'Payment could not be processed. Please try again.',

            ], 500);
        } catch (Exception $e) {
            DB::rollBack();

            $this->logPaymentFailure(
                'Hotspot Payment Failed',
                'Hotspot payment rollback for transaction ' .
                $transactionCode .
                ': ' .
                $e->getMessage()
            );

            return response()->json([

                'success' =>
                    false,

                'message' =>
                    'Payment could not be processed. Please try again.',

            ], 500);
        }
    }

    protected function syncVoucherToMikroTik(
        Voucher $voucher,
        Package $package
    ): void {
        try {
            $mikrotik = new MikroTikService();

            if (
                ! $mikrotik->connected()
            ) {
                throw new RuntimeException(
                    'MikroTik router is offline or unreachable'
                );
            }

            $mikrotik->createVoucher(

                $voucher->code,

                $package->mikrotik_profile,

                $package->duration_hours . 'h'
            );

            $voucher->update([

                'mikrotik_synced' =>
                    true,

                'sync_status' =>
                    'synced',

                'sync_error' =>
                    null,
            ]);
        } catch (Exception $e) {
            $voucher->update([

                'mikrotik_synced' =>
                    false,

                'sync_status' =>
                    'failed',

                'sync_error' =>
                    $e->getMessage(),
            ]);

            logActivity(
                'MikroTik Voucher Sync Failed',
                'Voucher ' .
                $voucher->code .
                ' sync failed: ' .
                $e->getMessage()
            );
        }
    }

    protected function transactionCodeFromRequest(
        Request $request,
        string $prefix
    ): string {
        return $request->transaction_code
            ?? $request->reference
            ?? $prefix . strtoupper(substr(uniqid(), -6));
    }

    protected function generateVoucherCode(): string
    {
        do {
            $code = 'FAST' . strtoupper(substr(uniqid(), -6));
        } while (
            Voucher::where(
                'code',
                $code
            )->exists()
        );

        return $code;
    }

    protected function normalizePaymentStatus(
        ?string $status,
        string $default
    ): string {
        if (
            $status === 'paid'
        ) {
            return 'completed';
        }

        return $status ?: $default;
    }

    protected function isDuplicateTransactionException(
        QueryException $e
    ): bool {
        $message = $e->getMessage();

        return (
            in_array(
                (string) $e->getCode(),
                [
                    '23000',
                    '23505',
                ],
                true
            ) &&
            (
                str_contains($message, 'payments_transaction_code_unique') ||
                str_contains($message, 'transaction_code')
            )
        );
    }

    protected function logPaymentFailure(
        string $action,
        string $description
    ): void {
        try {
            logActivity(
                $action,
                $description
            );
        } catch (Exception $e) {
            report($e);
        }
    }
}
