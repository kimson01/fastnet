@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-white">

            Customer Dashboard

        </h1>

        <a href="/admin/customers"
           class="btn btn-secondary">

            Back

        </a>

    </div>

    <!-- CUSTOMER INFO -->

    <div class="card bg-dark border-0 shadow mb-4">

        <div class="card-body text-white">

            <h3>

                {{ $customer->name }}

            </h3>

            <p>

                Phone:
                {{ $customer->phone }}

            </p>

            <p>

                Email:
                {{ $customer->email ?? 'N/A' }}

            </p>

            <p>

                Joined:
                {{ $customer->created_at }}

            </p>

        </div>

    </div>

    <!-- VOUCHERS -->

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <h4 class="text-white mb-4">

                Customer Vouchers

            </h4>

            <table class="table table-dark table-hover">

                <thead>

                    <tr>

                        <th>Code</th>

                        <th>Package</th>

                        <th>Status</th>

                        <th>Expires</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($customer->vouchers as $voucher)

                    <tr>

                        <td>

                            {{ $voucher->code }}

                        </td>

                        <td>

                            {{ $voucher->package->name ?? 'N/A' }}

                        </td>

                        <td>

                            {{ ucfirst($voucher->status) }}

                        </td>

                        <td>

                            {{ $voucher->expires_at }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center text-white">

                            No vouchers found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-white">

            Customer Dashboard

        </h1>

        <a href="/admin/customers"
           class="btn btn-secondary">

            Back

        </a>

    </div>

    <!-- CUSTOMER INFO -->

    <div class="card bg-dark border-0 shadow mb-4">

        <div class="card-body text-white">

            <h3>

                {{ $customer->name }}

            </h3>

            <p>

                Phone:
                {{ $customer->phone }}

            </p>

            <p>

                Email:
                {{ $customer->email ?? 'N/A' }}

            </p>

            <p>

                Joined:
                {{ $customer->created_at }}

            </p>

        </div>

    </div>

    <!-- VOUCHERS -->

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <h4 class="text-white mb-4">

                Customer Vouchers

            </h4>

            <table class="table table-dark table-hover">

                <thead>

                    <tr>

                        <th>Code</th>

                        <th>Package</th>

                        <th>Status</th>

                        <th>Expires</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($customer->vouchers as $voucher)

                    <tr>

                        <td>

                            {{ $voucher->code }}

                        </td>

                        <td>

                            {{ $voucher->package->name ?? 'N/A' }}

                        </td>

                        <td>

                            {{ ucfirst($voucher->status) }}

                        </td>

                        <td>

                            {{ $voucher->expires_at }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center text-white">

                            No vouchers found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection