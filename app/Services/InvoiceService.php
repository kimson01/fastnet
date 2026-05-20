<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use Carbon\Carbon;

class InvoiceService
{
    /**
     * Generate monthly invoices for all active PPPoE customers
     */
    public function generateMonthlyInvoices($billingDate = null)
    {
        $billingDate = $billingDate ?: Carbon::now();

        $activeCustomers = Customer::where('pppoe_active', true)
            ->whereHas('pppoePackage')
            ->get();

        $generatedCount = 0;

        foreach ($activeCustomers as $customer) {
            if ($this->shouldGenerateInvoice($customer, $billingDate)) {
                $this->createMonthlyInvoice($customer, $billingDate);
                $generatedCount++;
            }
        }

        return $generatedCount;
    }

    /**
     * Check if invoice should be generated for customer
     */
    protected function shouldGenerateInvoice(Customer $customer, Carbon $billingDate)
    {
        // Don't generate if customer has no package
        if (!$customer->pppoePackage) {
            return false;
        }

        // Don't generate if customer has pending invoice for this month
        $existingInvoice = Invoice::where('pppoe_customer_id', $customer->id)
            ->where('status', '!=', Invoice::STATUS_CANCELLED)
            ->whereMonth('created_at', $billingDate->month)
            ->whereYear('created_at', $billingDate->year)
            ->first();

        if ($existingInvoice) {
            return false;
        }

        return true;
    }

    /**
     * Create monthly invoice for customer
     */
    protected function createMonthlyInvoice(Customer $customer, Carbon $billingDate)
    {
        $invoiceNumber = 'INV-' . $billingDate->format('Ym') . '-' .
                        str_pad(Invoice::whereMonth('created_at', $billingDate->month)
                                ->whereYear('created_at', $billingDate->year)
                                ->count() + 1, 4, '0', STR_PAD_LEFT);

        $dueDate = $billingDate->copy()->addDays(7);

        Invoice::create([
            'pppoe_customer_id' => $customer->id,
            'invoice_number' => $invoiceNumber,
            'amount' => $customer->pppoePackage->price,
            'status' => Invoice::STATUS_PENDING,
            'due_date' => $dueDate,
            'description' => 'Monthly subscription - ' . $billingDate->format('F Y'),
        ]);
    }

    /**
     * Mark overdue invoices
     */
    public function markOverdueInvoices()
    {
        $overdueCount = Invoice::where('status', Invoice::STATUS_PENDING)
            ->where('due_date', '<', Carbon::now())
            ->update(['status' => Invoice::STATUS_OVERDUE]);

        return $overdueCount;
    }

    /**
     * Process suspension for customers with overdue invoices
     * This is a placeholder for the suspension workflow
     */
    public function processSuspensions()
    {
        $overdueInvoices = Invoice::where('status', Invoice::STATUS_OVERDUE)
            ->where('due_date', '<', Carbon::now()->subDays(7)) // 7 days grace period
            ->with('pppoeCustomer')
            ->get();

        $suspensionCount = 0;

        foreach ($overdueInvoices as $invoice) {
            if ($invoice->pppoeCustomer && $invoice->pppoeCustomer->pppoe_active) {
                // Here you would implement the actual suspension logic
                // e.g., disable PPPoE secret, send notification, etc.
                // $this->suspendCustomer($invoice->pppoeCustomer);
                $suspensionCount++;
            }
        }

        return $suspensionCount;
    }

    /**
     * Get invoice statistics
     */
    public function getInvoiceStatistics()
    {
        return [
            'total' => Invoice::count(),
            'pending' => Invoice::where('status', Invoice::STATUS_PENDING)->count(),
            'paid' => Invoice::where('status', Invoice::STATUS_PAID)->count(),
            'overdue' => Invoice::where('status', Invoice::STATUS_OVERDUE)->count(),
            'cancelled' => Invoice::where('status', Invoice::STATUS_CANCELLED)->count(),
            'total_revenue' => Invoice::where('status', Invoice::STATUS_PAID)->sum('amount'),
            'pending_revenue' => Invoice::where('status', Invoice::STATUS_PENDING)->sum('amount'),
        ];
    }

    /**
     * Generate invoice for specific customer
     */
    public function generateInvoiceForCustomer(Customer $customer, $amount = null, $description = null)
    {
        if (!$customer->pppoePackage) {
            throw new \Exception('Customer has no PPPoE package');
        }

        $amount = $amount ?: $customer->pppoePackage->price;
        $invoiceNumber = 'INV-' . date('Ym') . '-' . str_pad(Invoice::count() + 1, 4, '0', STR_PAD_LEFT);

        return Invoice::create([
            'pppoe_customer_id' => $customer->id,
            'invoice_number' => $invoiceNumber,
            'amount' => $amount,
            'status' => Invoice::STATUS_PENDING,
            'due_date' => Carbon::now()->addDays(7),
            'description' => $description ?: 'Monthly subscription - ' . $customer->full_name,
        ]);
    }
}