@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>

            Payments

        </h1>

        <a href="/admin/payments/create"
           class="btn btn-success">

            Record Payment

        </a>

    </div>

    <!-- SUCCESS -->

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <!-- TABLE -->

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Customer</th>

                        <th>Package</th>

                        <th>Voucher</th>

                        <th>Amount</th>

                        <th>Method</th>

                        <th>Status</th>

                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($payments as $payment)

                    <tr>

                        <!-- ID -->

                        <td>

                            {{ $payment->id }}

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            {{ $payment->customer->name ?? 'Walk-in Customer' }}

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            {{ $payment->package->name ?? 'N/A' }}

                        </td>

                        <!-- VOUCHER -->

                        <td>

                            {{ $payment->voucher->code ?? 'N/A' }}

                        </td>

                        <!-- AMOUNT -->

                        <td>

                            KES {{ number_format($payment->amount, 2) }}

                        </td>

                        <!-- METHOD -->

                        <td>

                            {{ ucfirst($payment->payment_method) }}

                        </td>

                        <!-- STATUS -->

                        <td>

                            <span class="badge bg-success">

                                {{ ucfirst($payment->status) }}

                            </span>

                        </td>

                        <!-- DATE -->

                        <td>

                            {{ $payment->created_at }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8"
                            class="text-center">

                            No payments found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection