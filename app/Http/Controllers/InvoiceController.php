<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with([

            'customer',
            'payment'

        ])->latest()
            ->paginate(20)
            ->withQueryString();

        return view(

            'admin.invoices.index',

            compact('invoices')

        );
    }

    public function show($id)
    {
        $invoice = Invoice::with([

            'customer',
            'payment'

        ])->findOrFail($id);

        return view(

            'admin.invoices.show',

            compact('invoice')

        );
    }
}
