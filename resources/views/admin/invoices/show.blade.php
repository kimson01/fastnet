@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">

                Invoice Details

            </h2>

            <p class="text-secondary mb-0">

                {{ $invoice->invoice_number }}

            </p>

        </div>

        <div>

            <a href="/admin/invoices"
               class="btn btn-secondary rounded-3 me-2">

                <i class="fas fa-arrow-left me-2"></i>
                Back

            </a>

            @if($invoice->status != 'paid')

            <a href="/admin/invoices/{{ $invoice->id }}/edit"
               class="btn btn-warning rounded-3">

                <i class="fas fa-edit me-2"></i>
                Edit

            </a>

            @endif

        </div>

    </div>

    <!-- INVOICE CARD -->

    <div class="card-custom">

        <div class="card-body p-5">

            <div class="row mb-5">

                <div class="col-md-6">

                    <h6 class="text-secondary mb-3">
                        BILL TO
                    </h6>

                    <h4 class="text-white mb-2">

                        {{ $invoice->pppoeCustomer->full_name ?? 'N/A' }}

                    </h4>

                    <p class="text-secondary mb-1">

                        <i class="fas fa-phone me-2"></i>
                        {{ $invoice->pppoeCustomer->phone ?? 'N/A' }}

                    </p>

                    <p class="text-secondary mb-1">

                        <i class="fas fa-envelope me-2"></i>
                        {{ $invoice->pppoeCustomer->email ?? 'N/A' }}

                    </p>

                    <p class="text-secondary">

                        <i class="fas fa-map-marker-alt me-2"></i>
                        {{ $invoice->pppoeCustomer->location ?? 'N/A' }}

                    </p>

                </div>

                <div class="col-md-6 text-end">

                    <h6 class="text-secondary mb-3">
                        INVOICE DETAILS
                    </h6>

                    <div class="mb-2">

                        <span class="text-secondary">Invoice Number:</span>

                        <span class="text-white fw-bold ms-2">
                            {{ $invoice->invoice_number }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Issue Date:</span>

                        <span class="text-white ms-2">
                            {{ $invoice->created_at->format('d M Y') }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Due Date:</span>

                        <span class="text-white ms-2">
                            {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}
                        </span>

                    </div>

                    <div>

                        <span class="text-secondary">Status:</span>

                        @if($invoice->status == 'paid')

                        <span class="badge bg-success rounded-pill px-3 py-2 ms-2">
                            Paid
                        </span>

                        @elseif($invoice->status == 'pending')

                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 ms-2">
                            Pending
                        </span>

                        @elseif($invoice->status == 'overdue')

                        <span class="badge bg-danger rounded-pill px-3 py-2 ms-2">
                            Overdue
                        </span>

                        @elseif($invoice->status == 'cancelled')

                        <span class="badge bg-secondary rounded-pill px-3 py-2 ms-2">
                            Cancelled
                        </span>

                        @endif

                    </div>

                </div>

            </div>

            <!-- TABLE -->

            <div class="table-responsive mb-4">

                <table class="table table-dark table-bordered">

                    <thead>

                        <tr>

                            <th>Description</th>

                            <th class="text-end">Amount</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>

                                {{ $invoice->description ?? 'Monthly Subscription' }}

                            </td>

                            <td class="text-end">
                                KES {{ number_format($invoice->amount, 2) }}
                            </td>

                        </tr>

                    </tbody>

                    <tfoot>

                        <tr>

                            <th class="text-end">
                                Total:
                            </th>

                            <th class="text-end">
                                KES {{ number_format($invoice->amount, 2) }}
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

            <!-- PAYMENT INFO -->

            @if($invoice->payment)

            <div class="alert alert-success">

                <h6 class="alert-heading">
                    <i class="fas fa-check-circle me-2"></i>
                    Payment Received
                </h6>

                <p class="mb-0">

                    <strong>Transaction:</strong> {{ $invoice->payment->transaction_code }}<br>

                    <strong>Method:</strong> {{ ucfirst($invoice->payment->payment_method) }}<br>

                    <strong>Date:</strong> {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y H:i') : 'N/A' }}

                </p>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection