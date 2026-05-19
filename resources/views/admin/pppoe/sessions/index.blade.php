@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">

                PPPoE Subscriber Monitor

            </h2>

            <p class="text-secondary mb-0">

                MikroTik PPPoE synchronization and subscriber tracking

            </p>

        </div>

        <button onclick="location.reload()"
                class="btn btn-success rounded-3">

            Refresh

        </button>

    </div>

    <!-- CARDS -->

    <div class="row g-4 mb-4">

        <!-- TOTAL -->

        <div class="col-md-3">

            <div class="card-custom">

                <small class="text-secondary">

                    TOTAL SUBSCRIBERS

                </small>

                <h2 class="fw-bold text-white mt-2">

                    {{ $totalCustomers }}

                </h2>

            </div>

        </div>

        <!-- SYNCED -->

        <div class="col-md-3">

            <div class="card-custom">

                <small class="text-secondary">

                    SYNCED USERS

                </small>

                <h2 class="fw-bold text-success mt-2">

                    {{ $syncedCustomers }}

                </h2>

            </div>

        </div>

        <!-- ONLINE -->

        <div class="col-md-3">

            <div class="card-custom">

                <small class="text-secondary">

                    ACTIVE SESSIONS

                </small>

                <h2 class="fw-bold text-info mt-2">

                    {{ count($activeUsers) }}

                </h2>

            </div>

        </div>

        <!-- EXPIRED -->

        <div class="col-md-3">

            <div class="card-custom">

                <small class="text-secondary">

                    EXPIRED USERS

                </small>

                <h2 class="fw-bold text-danger mt-2">

                    {{ $expiredCustomers }}

                </h2>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="card-custom">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Subscriber</th>

                        <th>Username</th>

                        <th>Package</th>

                        <th>Speed</th>

                        <th>MikroTik</th>

                        <th>Connection</th>

                        <th>Expiry</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($customers as $index => $customer)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            {{ $index + 1 }}

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            <div>

                                <div class="fw-semibold text-white">

                                    {{ $customer->full_name }}

                                </div>

                                <small class="text-secondary">

                                    {{ $customer->phone }}

                                </small>

                            </div>

                        </td>

                        <!-- USERNAME -->

                        <td>

                            <span class="badge bg-dark border border-secondary">

                                {{ $customer->username }}

                            </span>

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            {{ $customer->pppoePackage->name ?? 'N/A' }}

                        </td>

                        <!-- SPEED -->

                        <td>

                            <span class="badge bg-success">

                                {{ optional(optional($customer->pppoePackage)->bandwidthRule)->mikrotik_rate }}

                            </span>

                        </td>

                        <!-- SYNC -->

                        <td>

                            @if($customer->mikrotik_synced)

                                <span class="badge bg-success">

                                    Synced

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Failed

                                </span>

                            @endif

                        </td>

                        <!-- ACTIVE -->

                        <td>

                            @if(
                                in_array(
                                    $customer->username,
                                    $activeUsers
                                )
                            )

                                <span class="badge bg-success">

                                    Online

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Offline

                                </span>

                            @endif

                        </td>

                        <!-- EXPIRY -->

                        <td>

                            {{ $customer->expires_at }}

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if(
                                $customer->expires_at < now()
                            )

                                <span class="badge bg-danger">

                                    Expired

                                </span>

                            @else

                                <span class="badge bg-success">

                                    Active

                                </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="9"
                            class="text-center py-5 text-secondary">

                            No PPPoE subscribers found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $customers->links() }}

        </div>

    </div>

</div>

@endsection
