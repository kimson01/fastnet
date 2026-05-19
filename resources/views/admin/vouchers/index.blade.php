
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Voucher Management
            </h2>

            <p class="text-secondary mb-0">
                Manage hotspot vouchers, monitor activity and print customer access codes.
            </p>

        </div>

        <div class="d-flex flex-wrap gap-2">

            <button type="button"
                    class="btn btn-success rounded-3 px-4 js-confirm-action"
                    data-action="/admin/vouchers/sync"
                    data-method="POST"
                    data-title="Sync Used Vouchers"
                    data-message="Sync used hotspot vouchers from the MikroTik active sessions now?"
                    data-confirm-label="Sync Vouchers"
                    data-confirm-class="btn-success">

                <i class="bi bi-arrow-repeat"></i>

                Sync Used Vouchers

            </button>

        </div>

    </div>

    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">

        {{ session('success') }}

    </div>

    @endif

    <!-- STATS -->

    <div class="row g-4 mb-4">

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL VOUCHERS
                </small>

                <h2 class="fw-bold text-white">
                    {{ $totalVouchers }}
                </h2>

            </div>

        </div>

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    ONLINE USERS
                </small>

                <h2 class="fw-bold text-success">
                    {{ count($onlineUsers) }}
                </h2>

            </div>

        </div>

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    OFFLINE USERS
                </small>

                <h2 class="fw-bold text-danger">
                    {{ $totalVouchers - count($onlineUsers) }}
                </h2>

            </div>

        </div>

    </div>

    <!-- TABLE CARD -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    All Vouchers
                </h5>

                <small class="text-secondary">
                    Voucher tracking and hotspot monitoring
                </small>

            </div>

            <div class="d-flex gap-2 flex-wrap">

                <input type="text"
                       class="form-control"
                       placeholder="Search voucher..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- RESPONSIVE TABLE -->

        <div class="table-responsive">

            <table class="table align-middle table-dark table-hover">

                <thead>

                    <tr>

                        <th>Code</th>

                        <th>Package</th>

                        <th>Customer</th>

                        <th>Status</th>

                        <th>Expires</th>

                        <th>Created</th>

                        <th width="280">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($vouchers as $voucher)

                    <tr>

                        <!-- CODE -->

                        <td>

                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">

                                {{ $voucher->code }}

                            </span>

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            <div>

                                <div class="fw-semibold text-white">
                                    {{ $voucher->package->name ?? 'N/A' }}
                                </div>

                                <small class="text-secondary">
                                    {{ optional(optional($voucher->package)->bandwidthRule)->mikrotik_rate }}
                                </small>

                            </div>

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            @if($voucher->customer)

                                <div class="text-white fw-semibold">
                                    {{ $voucher->customer->full_name ?? $voucher->customer->name }}
                                </div>

                            @else

                                <span class="text-secondary">
                                    Walk-in Customer
                                </span>

                            @endif

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if(in_array($voucher->code, $onlineUsers))

                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    Online
                                </span>

                            @elseif($voucher->status == 'expired')

                                <span class="badge bg-danger rounded-pill px-3 py-2">
                                    Expired
                                </span>

                            @else

                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    Offline
                                </span>

                            @endif

                        </td>

                        <!-- EXPIRES -->

                        <td>

                            <small class="text-light">
                                {{ $voucher->expires_at }}
                            </small>

                        </td>

                        <!-- CREATED -->

                        <td>

                            <small class="text-secondary">
                                {{ $voucher->created_at }}
                            </small>

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                <!-- SHOW -->

                                <button class="btn btn-sm btn-primary rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#showModal{{ $voucher->id }}">

                                    <i class="bi bi-eye"></i>

                                    Show

                                </button>

                                <!-- PRINT -->

                                <button class="btn btn-sm btn-success rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#printModal{{ $voucher->id }}">

                                    <i class="bi bi-printer"></i>

                                    Print

                                </button>

                                <!-- HISTORY -->

                                <button class="btn btn-sm btn-warning rounded-3 text-dark"
                                        data-bs-toggle="modal"
                                        data-bs-target="#historyModal{{ $voucher->id }}">

                                    <i class="bi bi-clock-history"></i>

                                    History

                                </button>

                                <!-- DELETE -->

                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-3 js-confirm-action"
                                        data-action="/admin/vouchers/delete/{{ $voucher->id }}"
                                        data-method="DELETE"
                                        data-title="Delete Voucher"
                                        data-message="Delete voucher {{ $voucher->code }}? This cannot be undone."
                                        data-confirm-label="Delete Voucher"
                                        data-confirm-class="btn-danger">

                                    <i class="bi bi-trash"></i>

                                    Delete

                                </button>

                            </div>

                        </td>

                    </tr>

                    <!-- SHOW MODAL -->

                    <div class="modal fade"
                         id="showModal{{ $voucher->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title">
                                        Voucher Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <strong>Voucher Code:</strong>
                                        <br>
                                        {{ $voucher->code }}
                                    </div>

                                    <div class="mb-3">
                                        <strong>Package:</strong>
                                        <br>
                                        {{ $voucher->package->name ?? 'N/A' }}
                                    </div>

                                    <div class="mb-3">
                                        <strong>Speed:</strong>
                                        <br>
                                        {{ optional(optional($voucher->package)->bandwidthRule)->mikrotik_rate }}
                                    </div>

                                    <div class="mb-3">
                                        <strong>Status:</strong>
                                        <br>
                                        {{ $voucher->status }}
                                    </div>

                                    <div>
                                        <strong>Expiry:</strong>
                                        <br>
                                        {{ $voucher->expires_at }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                 <!-- PRINT MODAL -->

<div class="modal fade"
     id="printModal{{ $voucher->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4 overflow-hidden">

            <!-- HEADER -->

            <div class="modal-header border-secondary">

                <div class="d-flex align-items-center gap-3">

                    <!-- LOGO -->

                    <img src="{{ asset('assets/logofastnet.png') }}"
                         alt="FastNet"
                         style="
                            width:45px;
                            height:45px;
                            object-fit:contain;
                         ">

                    <div>

                        <h5 class="modal-title fw-bold mb-0">

                            Print Voucher

                        </h5>

                        <small class="text-secondary">

                            FastNet ISP Solutions

                        </small>

                    </div>

                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <!-- BODY -->

            <div class="modal-body text-center py-5">

                <!-- LARGE LOGO -->

                <img src="{{ asset('assets/logofastnet.png') }}"
                     alt="FastNet"
                     class="mb-4"
                     style="
                        width:90px;
                        object-fit:contain;
                        filter:
                            drop-shadow(
                                0 0 15px rgba(34,197,94,0.20)
                            );
                     ">

                <!-- VOUCHER CODE -->

                <h2 class="fw-bold text-success mb-3"
                    style="
                        letter-spacing:2px;
                    ">

                    {{ $voucher->code }}

                </h2>

                <!-- PACKAGE -->

                <div class="mb-4">

                    <span class="badge bg-success rounded-pill px-4 py-2">

                        {{ $voucher->package->name ?? 'N/A' }}

                    </span>

                </div>

                <!-- DETAILS -->

                <div class="bg-black bg-opacity-25 rounded-4 p-4 mb-4 border border-secondary">

                    <div class="row text-start">

                        <div class="col-6 mb-3">

                            <small class="text-secondary d-block">

                                Package

                            </small>

                            <strong>

                                {{ $voucher->package->name ?? 'N/A' }}

                            </strong>

                        </div>

                        <div class="col-6 mb-3">

                            <small class="text-secondary d-block">

                                Status

                            </small>

                            <strong class="text-success">

                                {{ ucfirst($voucher->status) }}

                            </strong>

                        </div>

                        <div class="col-6">

                            <small class="text-secondary d-block">

                                Created

                            </small>

                            <strong>

                                {{ $voucher->created_at->format('d M Y') }}

                            </strong>

                        </div>

                        <div class="col-6">

                            <small class="text-secondary d-block">

                                Expires

                            </small>

                            <strong>

                                {{ $voucher->expires_at
                                    ? \Carbon\Carbon::parse($voucher->expires_at)->format('d M Y')
                                    : 'N/A'
                                }}

                            </strong>

                        </div>

                    </div>

                </div>

                <!-- PRINT BUTTON -->

                <a href="/admin/vouchers/print/{{ $voucher->id }}"
                   target="_blank"
                   class="btn btn-success rounded-3 px-5 py-2 fw-semibold">

                    <i data-lucide="printer"></i>

                    Print Voucher

                </a>

            </div>

        </div>

    </div>

</div>
                    
                    <!-- HISTORY MODAL -->

                    <div class="modal fade"
                         id="historyModal{{ $voucher->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title">
                                        Voucher History
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    CREATED AT
                                                </small>

                                                <div class="text-white fw-semibold">
                                                    {{ $voucher->created_at }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    EXPIRY DATE
                                                </small>

                                                <div class="text-white fw-semibold">
                                                    {{ $voucher->expires_at }}
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="card-custom mt-3">

                                        <small class="text-secondary d-block mb-2">
                                            CURRENT STATUS
                                        </small>

                                        <div class="fw-bold text-success text-capitalize">
                                            {{ $voucher->status }}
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

                            No vouchers found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $vouchers->links() }}

        </div>

    </div>

</div>

<!-- AUTO REFRESH -->

<script>

    setTimeout(() => {

        location.reload();

    }, 30000);

</script>

@endsection
