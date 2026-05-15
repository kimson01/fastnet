@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-white">

            Create Customer

        </h1>

        <a href="/admin/customers"
           class="btn btn-secondary">

            Back

        </a>

    </div>

    @if($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <form action="/admin/customers/store"
                  method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label text-white">

                            Full Name

                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control bg-secondary text-white border-0"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label text-white">

                            Phone Number

                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control bg-secondary text-white border-0"
                            required>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label text-white">

                            Email Address

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control bg-secondary text-white border-0">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label text-white">

                            Location

                        </label>

                        <input
                            type="text"
                            name="location"
                            class="form-control bg-secondary text-white border-0">

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label text-white">

                            Account Type

                        </label>

                        <select
                            name="account_type"
                            class="form-select bg-secondary text-white border-0">

                            <option value="hotspot">

                                Hotspot

                            </option>

                            <option value="pppoe">

                                PPPoE

                            </option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label text-white">

                            Package

                        </label>

                        <select
                            name="package_id"
                            class="form-select bg-secondary text-white border-0"
                            required>

                            @foreach($packages as $package)

                            <option value="{{ $package->id }}">

                                {{ $package->name }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Save Customer

                </button>

            </form>

        </div>

    </div>

</div>

@endsection