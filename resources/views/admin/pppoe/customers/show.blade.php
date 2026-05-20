@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">

                PPPoE Customer Details

            </h2>

            <p class="text-secondary mb-0">

                {{ $customer->full_name }}

            </p>

        </div>

        <div>

            <a href="/admin/pppoe/customers"
               class="btn btn-secondary rounded-3 me-2">

                <i class="fas fa-arrow-left me-2"></i>
                Back to Customers

            </a>

            <a href="/admin/pppoe/customers/{{ $customer->id }}/edit"
               class="btn btn-warning rounded-3">

                <i class="fas fa-edit me-2"></i>
                Edit

            </a>

        </div>

    </div>

    <!-- CUSTOMER INFO CARD -->

    <div class="card-custom mb-4">

        <div class="card-body p-5">

            <div class="row">

                <div class="col-md-6">

                    <h6 class="text-secondary mb-3">
                        CUSTOMER INFORMATION
                    </h6>

                    <div class="mb-2">

                        <span class="text-secondary">Full Name:</span>

                        <span class="text-white fw-bold ms-2">
                            {{ $customer->full_name }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Username:</span>

                        <span class="text-white ms-2">
                            {{ $customer->username }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Phone:</span>

                        <span class="text-white ms-2">
                            {{ $customer->phone ?? 'N/A' }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Email:</span>

                        <span class="text-white ms-2">
                            {{ $customer->email ?? 'N/A' }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Location:</span>

                        <span class="text-white ms-2">
                            {{ $customer->location ?? 'N/A' }}
                        </span>

                    </div>

                </div>

                <div class="col-md-6">

                    <h6 class="text-secondary mb-3">
                        SUBSCRIPTION DETAILS
                    </h6>

                    <div class="mb-2">

                        <span class="text-secondary">Package:</span>

                        <span class="text-white ms-2">
                            {{ $customer->pppoePackage->name ?? 'N/A' }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Status:</span>

                        @if($customer->pppoe_active)

                        <span class="badge bg-success rounded-pill px-3 py-2 ms-2">
                            Active
                        </span>

                        @else

                        <span class="badge bg-danger rounded-pill px-3 py-2 ms-2">
                            Inactive
                        </span>

                        @endif

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">Expires At:</span>

                        <span class="text-white ms-2">
                            {{ $customer->expires_at ? $customer->expires_at->format('d M Y') : 'N/A' }}
                        </span>

                    </div>

                    <div class="mb-2">

                        <span class="text-secondary">MikroTik Synced:</span>

                        @if($customer->mikrotik_synced)

                        <span class="badge bg-success rounded-pill px-3 py-2 ms-2">
                            Yes
                        </span>

                        @else

                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 ms-2">
                            No
                        </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- INVOICE HISTORY CARD -->

    <div class="card-custom">

        <div class="card-body p-5">

            <h6 class="text-secondary mb-4">
                INVOICE HISTORY
            </h6>

            @if($customer->invoices->count() > 0)

            <div class="table-responsive">

                <table class="table table-dark table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Invoice Number</th>

                            <th>Amount</th>

                            <th>Status</th>

                            <th>Due Date</th>

                            <th>Payment Date</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($customer->invoices as $invoice)

                        <tr>

                            <td>

                                <span class="badge bg-dark border border-secondary">
                                    {{ $invoice->invoice_number }}
                                </span>

                            </td>

                            <td>
                                KES {{ number_format($invoice->amount, 2) }}
                            </td>

                            <td>

                                @if($invoice->status == 'paid')

                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    Paid
                                </span>

                                @elseif($invoice->status == 'pending')

                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                    Pending
                                </span>

                                @elseif($invoice->status == 'overdue')

                                <span class="badge bg-danger rounded-pill px-3 py-2">
                                    Overdue
                                </span>

                                @elseif($invoice->status == 'cancelled')

                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    Cancelled
                                </span>

                                @endif

                            </td>

                            <td>
                                {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}
                            </td>

                            <td>
                                {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y') : 'N/A' }}
                            </td>

                            <td>

                                <a href="/admin/invoices/{{ $invoice->id }}"
                                   class="btn btn-success btn-sm rounded-3">

                                    View

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @else

            <div class="text-center py-5 text-secondary">

                No invoice history found

            </div>

            @endif

        </div>

    </div>

</div>

@endsection