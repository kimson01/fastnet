<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['pppoeCustomer', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->has('customer_id') && $request->customer_id != '') {
            $query->where('pppoe_customer_id', $request->customer_id);
        }

        // Search by invoice number
        if ($request->has('search') && $request->search != '') {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        $invoices = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $customers = Customer::where('pppoe_active', true)->get();

        return view(
            'admin.invoices.index',
            compact('invoices', 'customers')
        );
    }

    public function create()
    {
        $customers = Customer::where('pppoe_active', true)->get();

        return view(
            'admin.invoices.create',
            compact('customers')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'pppoe_customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $customer = Customer::findOrFail($request->pppoe_customer_id);

        // Generate invoice number
        $monthPrefix = date('Ym');
        $lastInvoice = Invoice::where('invoice_number', 'like', "INV-{$monthPrefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastInvoice ? (int)substr($lastInvoice->invoice_number, -4) + 1 : 1;
        $invoiceNumber = 'INV-' . $monthPrefix . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'pppoe_customer_id' => $request->pppoe_customer_id,
            'invoice_number' => $invoiceNumber,
            'amount' => $request->amount,
            'status' => Invoice::STATUS_PENDING,
            'due_date' => $request->due_date,
            'description' => $request->description ?: 'Monthly subscription - ' . $customer->full_name,
        ]);

        logActivity(
            'Invoice Created',
            'Created invoice ' . $invoice->invoice_number . ' for customer: ' . $customer->full_name
        );

        // Return JSON response for modal form
        return response()->json([
            'success' => true,
            'message' => 'Invoice created successfully',
            'invoice' => $invoice
        ]);
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'pppoeCustomer',
            'payment'
        ])->findOrFail($id);

        return view(
            'admin.invoices.show',
            compact('invoice')
        );
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        $customers = Customer::where('pppoe_active', true)->get();

        return view(
            'admin.invoices.edit',
            compact('invoice', 'customers')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pppoe_customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'description' => 'nullable|string',
            'status' => 'required|in:' . implode(',', Invoice::STATUSES),
        ]);

        $invoice = Invoice::findOrFail($id);

        $updateData = [
            'pppoe_customer_id' => $request->pppoe_customer_id,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'description' => $request->description,
            'status' => $request->status,
        ];

        // If status is being changed to paid, set paid_at
        if ($request->status == Invoice::STATUS_PAID && !$invoice->paid_at) {
            $updateData['paid_at'] = now();
        }

        $invoice->update($updateData);

        logActivity(
            'Invoice Updated',
            'Updated invoice ' . $invoice->invoice_number
        );

        // Return JSON response for modal form
        return response()->json([
            'success' => true,
            'message' => 'Invoice updated successfully',
            'invoice' => $invoice
        ]);
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);

        // Only allow deletion of pending invoices
        if ($invoice->status == Invoice::STATUS_PAID) {
            return back()->with('error', 'Cannot delete paid invoices');
        }

        $invoiceNumber = $invoice->invoice_number;
        $invoice->delete();

        logActivity(
            'Invoice Deleted',
            'Deleted invoice ' . $invoiceNumber
        );

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Invoice deleted successfully');
    }
}
