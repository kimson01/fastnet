

@extends('admin.layouts.app')

@section('content')

<!-- PAGE HEADER -->

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

    <div>

        <h2 class="fw-bold text-white mb-1">
            Dashboard
        </h2>

        <p class="text-secondary mb-0">
            Monitor vouchers, billing, customers and hotspot activity.
        </p>

    </div>

    <div class="d-flex gap-2 flex-wrap">

        <a href="/admin/vouchers"
           class="btn btn-primary rounded-3 px-4">

            <i class="bi bi-ticket-perforated"></i>

            Vouchers

        </a>

        <a href="/admin/packages"
           class="btn btn-dark border border-secondary rounded-3 px-4 text-white">

            <i class="bi bi-box-seam"></i>

            Packages

        </a>

    </div>

</div>

<!-- STATS -->

<div class="row g-4 mb-4">

    <!-- TOTAL VOUCHERS -->

    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card-custom h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-secondary d-block mb-2">
                        TOTAL VOUCHERS
                    </small>

                    <h2 class="fw-bold text-white mb-1">
                        {{ $totalVouchers }}
                    </h2>

                    <small class="text-secondary">
                        Generated hotspot vouchers
                    </small>

                </div>

                <div class="bg-success bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-ticket-perforated text-success"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- USED -->

    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card-custom h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-secondary d-block mb-2">
                        USED VOUCHERS
                    </small>

                    <h2 class="fw-bold text-danger mb-1">
                        {{ $usedVouchers }}
                    </h2>

                    <small class="text-secondary">
                        Consumed hotspot accounts
                    </small>

                </div>

                <div class="bg-danger bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-wifi-off text-danger"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- UNUSED -->

    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card-custom h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-secondary d-block mb-2">
                        AVAILABLE VOUCHERS
                    </small>

                    <h2 class="fw-bold text-success mb-1">
                        {{ $unusedVouchers }}
                    </h2>

                    <small class="text-secondary">
                        Ready for customers
                    </small>

                </div>

                <div class="bg-success bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-check-circle text-success"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- PACKAGES -->

    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card-custom h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-secondary d-block mb-2">
                        TOTAL PACKAGES
                    </small>

                    <h2 class="fw-bold text-white mb-1">
                        {{ $totalPackages }}
                    </h2>

                    <small class="text-secondary">
                        Internet plans available
                    </small>

                </div>

                <div class="bg-primary bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-box text-primary"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- SECOND ROW -->

<div class="row g-4 mb-4">

    <!-- ACTIVE SESSIONS -->

    <div class="col-12 col-lg-4">

        <div class="card-custom h-100">

            <div class="d-flex justify-content-between align-items-start mb-3">

                <div>

                    <small class="text-secondary d-block mb-2">
                        ACTIVE SESSIONS
                    </small>

                    <h1 class="fw-bold text-success">
                        {{ $activeSessions }}
                    </h1>

                </div>

                <div class="bg-success bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-router-fill text-success"></i>
                </div>

            </div>

            <p class="text-secondary mb-0">
                Connected hotspot and PPPoE users.
            </p>

        </div>

    </div>

    <!-- QUICK ACTIONS -->

    <div class="col-12 col-lg-8">

        <div class="card-custom h-100">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h5 class="fw-bold text-white mb-1">
                        Quick Actions
                    </h5>

                    <small class="text-secondary">
                        Frequently used system modules
                    </small>

                </div>

            </div>

            <div class="row g-3">

                <div class="col-12 col-md-6 col-xl-3">

                    <a href="/admin/vouchers"
                       class="text-decoration-none">

                        <div class="card-custom text-center h-100 border border-success-subtle">

                            <div class="mb-3">
                                <i class="bi bi-ticket-perforated-fill text-success fs-1"></i>
                            </div>

                            <h6 class="fw-bold text-white">
                                Vouchers
                            </h6>

                            <small class="text-secondary">
                                Generate and manage hotspot vouchers
                            </small>

                        </div>

                    </a>

                </div>

                <div class="col-12 col-md-6 col-xl-3">

                    <a href="/admin/customers"
                       class="text-decoration-none">

                        <div class="card-custom text-center h-100 border border-success-subtle">

                            <div class="mb-3">
                                <i class="bi bi-people-fill text-success fs-1"></i>
                            </div>

                            <h6 class="fw-bold text-white">
                                Customers
                            </h6>

                            <small class="text-secondary">
                                Manage customer accounts
                            </small>

                        </div>

                    </a>

                </div>

                <div class="col-12 col-md-6 col-xl-3">

                    <a href="/admin/payments"
                       class="text-decoration-none">

                        <div class="card-custom text-center h-100 border border-success-subtle">

                            <div class="mb-3">
                                <i class="bi bi-credit-card-fill text-success fs-1"></i>
                            </div>

                            <h6 class="fw-bold text-white">
                                Payments
                            </h6>

                            <small class="text-secondary">
                                View M-Pesa and manual payments
                            </small>

                        </div>

                    </a>

                </div>

                <div class="col-12 col-md-6 col-xl-3">

                    <a href="/admin/bandwidth-rules"
                       class="text-decoration-none">

                        <div class="card-custom text-center h-100 border border-success-subtle">

                            <div class="mb-3">
                                <i class="bi bi-speedometer2 text-success fs-1"></i>
                            </div>

                            <h6 class="fw-bold text-white">
                                Bandwidth
                            </h6>

                            <small class="text-secondary">
                                Control speed limits and shaping
                            </small>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

