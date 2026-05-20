@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>

            Record Payment

        </h1>

        <a href="/admin/payments"
           class="btn btn-secondary">

            Back

        </a>

    </div>

    <!-- FORM -->

    <div class="card shadow border-0">

        <div class="card-body">

            <form method="POST"
                  action="/admin/payments/store">

                @csrf

                <!-- CUSTOMER -->

                <div class="mb-3">

                    <label class="form-label">

                        Customer

                    </label>

                    <select name="customer_id"
                            class="form-control">

                        <option value="">

                            Walk-in Customer

                        </option>

                        @foreach($customers as $customer)

                        <option value="{{ $customer->id }}">

                            {{ $customer->name }}
                            -
                            {{ $customer->phone }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- PACKAGE -->

                <div class="mb-3">

                    <label class="form-label">

                        Package

                    </label>

                    <select name="package_id"
                            class="form-control"
                            required>

                        @foreach($packages as $package)

                        <option value="{{ $package->id }}">

                            {{ $package->name }}
                            -
                            KES {{ $package->price }}

                        </option>

                        @endforeach

                    </select>

                </div>
<div class="mb-3">

    <label class="form-label">

        Phone Number

    </label>

    <input type="text"

           name="phone"

           class="form-control"

           placeholder="2547XXXXXXXX"

           required>

</div>
                <!-- PAYMENT METHOD -->

                <div class="mb-3">

                    <label class="form-label">

                        Payment Method

                    </label>

                    <select name="payment_method"
                            class="form-control">

                        <option value="cash">

                            Cash

                        </option>

                        <option value="mpesa">

                            M-Pesa

                        </option>

                    </select>

                </div>

                <!-- TRANSACTION CODE -->

                <div class="mb-3">

                    <label class="form-label">

                        Transaction Code

                    </label>

                    <input type="text"
                           name="transaction_code"
                           class="form-control">

                </div>

                <!-- BUTTON -->

                <button class="btn btn-success rounded-3">

                    Record Payment

                </button>

            </form>

        </div>

    </div>

</div>

@endsection