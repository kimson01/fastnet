@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">

                Invoices

            </h2>

            <p class="text-secondary mb-0">

                FastNet billing invoices

            </p>

        </div>

    </div>

    <!-- TABLE CARD -->

    <div class="card-custom">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Invoice</th>

                        <th>Customer</th>

                        <th>Amount</th>

                        <th>Status</th>

                        <th>Date</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($invoices as $invoice)

                    <tr>

                        <!-- ID -->

                        <td>

                            {{ $invoice->id }}

                        </td>

                        <!-- INVOICE NUMBER -->

                        <td>

                            <span class="badge bg-dark border border-secondary">

                                {{ $invoice->invoice_number }}

                            </span>

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            {{ $invoice->customer->full_name ?? 'Walk-in Customer' }}

                        </td>

                        <!-- AMOUNT -->

                        <td>

                            KES {{ number_format($invoice->amount, 2) }}

                        </td>

                        <!-- STATUS -->

                        <td>

                            <span class="badge bg-success rounded-pill px-3 py-2">

                                {{ ucfirst($invoice->status) }}

                            </span>

                        </td>

                        <!-- DATE -->

                        <td>

                            {{ $invoice->created_at->format('d M Y') }}

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <a href="/admin/invoices/{{ $invoice->id }}"
                               class="btn btn-success btn-sm rounded-3">

                                View

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-5 text-secondary">

                            No invoices found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $invoices->links() }}

        </div>

    </div>

</div>

@endsection

