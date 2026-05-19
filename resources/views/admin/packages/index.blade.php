
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Package Management
            </h2>

            <p class="text-secondary mb-0">
                Manage internet plans, MikroTik profiles and bandwidth assignments.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

        <button type="button"
        class="btn btn-success rounded-3 px-4"
        data-bs-toggle="modal"
        data-bs-target="#createPackageModal">

    <i data-lucide="plus"></i>

    Create Package

</button>

        </div>

    </div>

    <!-- STATS -->

    <div class="row g-4 mb-4">

        <!-- TOTAL PACKAGES -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL PACKAGES
                </small>

                <h2 class="fw-bold text-white">
                    {{ $totalPackages }}
                </h2>

            </div>

        </div>

        <!-- ACTIVE SPEED PROFILES -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    BANDWIDTH RULES
                </small>

                <h2 class="fw-bold text-success">
                    {{ $packagesWithRules }}
                </h2>

            </div>

        </div>

        <!-- TOTAL VALUE -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    AVERAGE PACKAGE PRICE
                </small>

                <h2 class="fw-bold text-warning">
                    KES {{ number_format($packages->avg('price'), 0) }}
                </h2>

            </div>

        </div>

    </div>

    <!-- PACKAGES TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    Internet Packages
                </h5>

                <small class="text-secondary">
                    Package pricing, speeds and MikroTik integration
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search packages..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- RESPONSIVE TABLE -->

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Package</th>

                        <th>Price</th>

                        <th>Speed</th>

                        <th>Duration</th>

                        <th>MikroTik Profile</th>

                        <th width="180">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($packages as $package)

                    <tr>

                        <!-- ID -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                #{{ $package->id }}
                            </span>

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            <div>

                                <div class="fw-semibold text-white">
                                    {{ $package->name }}
                                </div>

                                <small class="text-secondary">
                                    ISP Internet Package
                                </small>

                            </div>

                        </td>

                        <!-- PRICE -->

                        <td>

                            <span class="fw-bold text-success">
                                KES {{ number_format($package->price) }}
                            </span>

                        </td>

                        <!-- SPEED -->

                        <td>

                            @if($package->bandwidthRule)

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    {{ $package->bandwidthRule->mikrotik_rate }}

                                </span>

                            @else

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    No Rule

                                </span>

                            @endif

                        </td>

                        <!-- DURATION -->

                        <td>

                            <span class="text-light">

                                {{ $package->duration_hours }} Hours

                            </span>

                        </td>

                        <!-- PROFILE -->

                        <td>

                            <span class="text-secondary">

                                {{ $package->mikrotik_profile }}

                            </span>

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                <!-- VIEW -->

                                <button class="btn btn-sm btn-primary rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#packageModal{{ $package->id }}">

                                    <i data-lucide="eye"></i>

                                </button>

                                <!-- EDIT -->

                               <button type="button"
        class="btn btn-sm btn-warning rounded-3 text-dark"
        data-bs-toggle="modal"
        data-bs-target="#editPackageModal{{ $package->id }}">

    <i data-lucide="pencil"></i>

</button>

                                <!-- DELETE -->

                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-3 js-confirm-action"
                                        data-action="/admin/packages/delete/{{ $package->id }}"
                                        data-method="DELETE"
                                        data-title="Delete Package"
                                        data-message="Delete {{ $package->name }}? Existing payments and vouchers will keep their history."
                                        data-confirm-label="Delete Package"
                                        data-confirm-class="btn-danger">

                                    <i data-lucide="trash-2"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                    <!-- PACKAGE MODAL -->

                    <div class="modal fade"
                         id="packageModal{{ $package->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Package Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <div class="col-12">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    PACKAGE NAME
                                                </small>

                                                <div class="fw-bold text-white">
                                                    {{ $package->name }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    PRICE
                                                </small>

                                                <div class="fw-bold text-success">
                                                    KES {{ number_format($package->price) }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    SPEED LIMIT
                                                </small>

                                                <div class="fw-bold text-white">

                                                    {{ optional($package->bandwidthRule)->mikrotik_rate }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    DURATION
                                                </small>

                                                <div class="fw-bold text-warning">

                                                    {{ $package->duration_hours }} Hours

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    PROFILE
                                                </small>

                                                <div class="fw-bold text-info">

                                                    {{ $package->mikrotik_profile }}

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-5 text-secondary">

                            No packages found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $packages->links() }}

        </div>

    </div>

</div>
<!-- CREATE PACKAGE MODAL -->

<div class="modal fade"
     id="createPackageModal"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form method="POST"
              action="/admin/packages/store">

            @csrf

            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                <div class="modal-header border-secondary">

                    <h5 class="modal-title fw-bold">
                        Create Hotspot Package
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Package Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control bg-dark text-white border-secondary"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Price
                            </label>

                            <input type="number"
                                   name="price"
                                   class="form-control bg-dark text-white border-secondary"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Duration Hours
                            </label>

                            <input type="number"
                                   name="duration_hours"
                                   class="form-control bg-dark text-white border-secondary"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                MikroTik Profile
                            </label>

                            <input type="text"
                                   name="mikrotik_profile"
                                   class="form-control bg-dark text-white border-secondary"
                                   required>

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                Bandwidth Rule
                            </label>

                            <select name="bandwidth_rule_id"
                                    class="form-select bg-dark text-white border-secondary">

                                <option value="">
                                    Select Rule
                                </option>

                                @foreach($bandwidthRules as $rule)

                                <option value="{{ $rule->id }}">

                                    {{ $rule->name }}

                                    -

                                    {{ $rule->mikrotik_rate }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer border-secondary">

                    <button type="button"
                            class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="btn btn-success rounded-3">

                        Save Package

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection

