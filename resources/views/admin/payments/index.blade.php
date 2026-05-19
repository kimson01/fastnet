@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Payment Management
            </h2>

            <p class="text-secondary mb-0">
                Monitor customer payments, M-Pesa transactions and voucher purchases.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button class="btn btn-success rounded-3 px-4"
        data-bs-toggle="modal"
        data-bs-target="#recordPaymentModal">

    <i data-lucide="wallet"></i>

    Record Payment

</button>
        </div>

    </div>

    <!-- SUCCESS ALERT -->

    @if(session('success'))

    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">

        {{ session('success') }}

    </div>

    @endif

    @if(session('error'))

    <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">

        {{ session('error') }}

    </div>

    @endif

    <!-- SUMMARY CARDS -->

    <div class="row g-4 mb-4">

        <!-- TOTAL PAYMENTS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL PAYMENTS
                </small>

                <h2 class="fw-bold text-white">
                    {{ $totalPayments }}
                </h2>

            </div>

        </div>

        <!-- TOTAL REVENUE -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL REVENUE
                </small>

                <h2 class="fw-bold text-success">
                    KES {{ number_format($totalRevenue, 2) }}
                </h2>

            </div>

        </div>

        <!-- MPESA PAYMENTS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    M-PESA PAYMENTS
                </small>

                <h2 class="fw-bold text-warning">
                    {{ $mpesaPayments }}
                </h2>

            </div>

        </div>

    </div>

    <!-- PAYMENTS TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    Payment Transactions
                </h5>

                <small class="text-secondary">
                    Payment tracking, vouchers and customer billing history
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search payments..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- RESPONSIVE TABLE -->

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Customer</th>

                        <th>Package</th>

                        <th>Voucher</th>

                        <th>Amount</th>

                        <th>Method</th>

                        <th>Status</th>

                        <th>Date</th>

                        <th width="170">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($payments as $payment)

                    <tr>

                        <!-- ID -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">

                                #{{ $payment->id }}

                            </span>

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-success bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                     style="
                                        width:45px;
                                        height:45px;
                                     ">

                                    <i data-lucide="user"
                                       class="text-success"
                                       style="
                                            width:20px;
                                            height:20px;
                                       "></i>

                                </div>

                                <div>

                                    <div class="fw-semibold text-white">

                                        {{ $payment->customer->full_name ?? $payment->customer->name ?? 'Walk-in Customer' }}

                                    </div>

                                    <small class="text-secondary">

                                        Customer Payment

                                    </small>

                                </div>

                            </div>

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            <div>

                                <div class="fw-semibold text-white">

                                    {{ $payment->package->name ?? 'N/A' }}

                                </div>

                                <small class="text-secondary">

                                    {{ optional(optional($payment->package)->bandwidthRule)->mikrotik_rate }}

                                </small>

                            </div>

                        </td>

                        <!-- VOUCHER -->

                        <td>

                            @if($payment->voucher)

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    {{ $payment->voucher->code }}

                                </span>

                            @else

                                <span class="text-secondary">

                                    N/A

                                </span>

                            @endif

                        </td>

                        <!-- AMOUNT -->

                        <td>

                            <span class="fw-bold text-success">

                                KES {{ number_format($payment->amount, 2) }}

                            </span>

                        </td>

                        <!-- METHOD -->

                        <td>

                            @if($payment->payment_method == 'mpesa')

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    M-Pesa

                                </span>

                            @elseif($payment->payment_method == 'cash')

                                <span class="badge bg-warning rounded-pill px-3 py-2 text-dark">

                                    Cash

                                </span>

                            @else

                                <span class="badge bg-info rounded-pill px-3 py-2">

                                    {{ ucfirst($payment->payment_method) }}

                                </span>

                            @endif

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if(in_array($payment->status, ['paid', 'completed']))

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    {{ $payment->status == 'completed' ? 'Completed' : 'Paid' }}

                                </span>

                            @elseif($payment->status == 'pending')

                                <span class="badge bg-warning rounded-pill px-3 py-2 text-dark">

                                    Pending

                                </span>

                            @elseif(in_array($payment->status, ['reversed', 'refunded']))

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    {{ ucfirst($payment->status) }}

                                </span>

                            @else

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    Failed

                                </span>

                            @endif

                        </td>

                        <!-- DATE -->

                        <td>

                            <small class="text-secondary">

                                {{ $payment->created_at }}

                            </small>

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                <!-- VIEW -->

                                <button class="btn btn-sm btn-primary rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#paymentModal{{ $payment->id }}">

                                    <i data-lucide="eye"></i>

                                </button>

                                <!-- RECEIPT -->

                                <button class="btn btn-sm btn-success rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#receiptModal{{ $payment->id }}">

                                    <i data-lucide="receipt"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                    <!-- PAYMENT DETAILS MODAL -->

                    <div class="modal fade"
                         id="paymentModal{{ $payment->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Payment Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <!-- CUSTOMER -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    CUSTOMER
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $payment->customer->full_name ?? $payment->customer->name ?? 'Walk-in Customer' }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- AMOUNT -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    AMOUNT
                                                </small>

                                                <div class="fw-bold text-success">

                                                    KES {{ number_format($payment->amount, 2) }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- PACKAGE -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    PACKAGE
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $payment->package->name ?? 'N/A' }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- PAYMENT METHOD -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    PAYMENT METHOD
                                                </small>

                                                <div class="fw-semibold text-warning">

                                                    {{ ucfirst($payment->payment_method) }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- STATUS -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    STATUS
                                                </small>

                                                <div class="fw-semibold text-info text-capitalize">

                                                    {{ $payment->status }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- DATE -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    PAYMENT DATE
                                                </small>

                                                <div class="fw-semibold text-danger">

                                                    {{ $payment->created_at }}

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- RECEIPT MODAL -->

                    <div class="modal fade"
                         id="receiptModal{{ $payment->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Payment Receipt
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body text-center">

                                    <div class="mb-4">

                                        <i data-lucide="badge-check"
                                           class="text-success"
                                           style="
                                                width:60px;
                                                height:60px;
                                           "></i>

                                    </div>

                                    <h4 class="fw-bold text-success mb-3">

                                        KES {{ number_format($payment->amount, 2) }}

                                    </h4>

                                    <p class="text-secondary mb-2">

                                        Payment received from

                                    </p>

                                    <h6 class="text-white fw-semibold mb-4">

                                        {{ $payment->customer->full_name ?? $payment->customer->name ?? 'Walk-in Customer' }}

                                    </h6>

                                    <button class="btn btn-success rounded-3 px-4"
                                            onclick="window.print()">

                                        <i data-lucide="printer"></i>

                                        Print Receipt

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty

                    <tr>

                        <td colspan="9"
                            class="text-center py-5 text-secondary">

                            No payments found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $payments->links() }}

        </div>

    </div>

</div>
<!-- RECORD PAYMENT MODAL -->

<div class="modal fade"
     id="recordPaymentModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <!-- HEADER -->

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">

                    Record Payment

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <!-- FORM -->

            <form method="POST"
                  action="/admin/payments">

                @csrf

                <div class="modal-body">

                    <div class="row g-3">

                        <!-- CUSTOMER -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Customer
                            </label>

                            <select name="customer_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Customer
                                </option>

                                @foreach($customers as $customer)

                                <option value="{{ $customer->id }}">

                                    {{ $customer->full_name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- PACKAGE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Package
                            </label>

                            <select name="package_id"
                                    class="form-select">

                                <option value="">
                                    Select Package
                                </option>

                                @foreach($packages as $package)

                                <option value="{{ $package->id }}">

                                    {{ $package->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- AMOUNT -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Amount
                            </label>

                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PAYMENT METHOD -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Payment Method
                            </label>

                            <select name="payment_method"
                                    class="form-select"
                                    required>

                                <option value="cash">
                                    Cash
                                </option>

                                <option value="mpesa">
                                    M-Pesa
                                </option>

                                <option value="bank">
                                    Bank
                                </option>

                            </select>

                        </div>

                        <!-- STATUS -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status"
                                    class="form-select">

                                <option value="paid">
                                    Paid
                                </option>

                                <option value="pending">
                                    Pending
                                </option>

                            </select>

                        </div>

                        <!-- REFERENCE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Transaction Reference
                            </label>

                            <input type="text"
                                   name="reference"
                                   class="form-control">

                        </div>

                    </div>

                </div>

                <!-- FOOTER -->

                <div class="modal-footer border-secondary">

                    <button type="button"
                            class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">

                        Close

                    </button>

                    <button type="submit"
                            class="btn btn-success rounded-3">

                        Save Payment

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection
