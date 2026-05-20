@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="mb-4">

        Bulk Voucher Generator

    </h1>

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <div class="card shadow border-0">

        <div class="card-body">

            <form method="POST"
                  action="/admin/vouchers/bulk">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Select Package

                    </label>

                    <select name="package_id"
                            class="form-control"
                            required>

                        @foreach($packages as $package)

                        <option value="{{ $package->id }}">

                            {{ $package->name }}

                            -
                            {{ $package->duration_hours }}h

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Number of Vouchers

                    </label>

                    <input type="number"
                           name="quantity"
                           class="form-control"
                           min="1"
                           max="500"
                           required>

                </div>

                <button class="btn btn-success rounded-3">

                    Generate Bulk Vouchers

                </button>

            </form>

        </div>

    </div>

</div>

@endsection