@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1 class="fw-bold">
            Dashboard
        </h1>

        <p class="text-muted">
            Live billing, vouchers, and hotspot activity.
        </p>

    </div>

    <a href="/packages"
       class="btn btn-success">

        Generate Vouchers

    </a>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    TOTAL VOUCHERS
                </h6>

                <h1 class="fw-bold">
                    {{ $totalVouchers }}
                </h1>

                <small class="text-muted">
                    Generated vouchers
                </small>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    USED VOUCHERS
                </h6>

                <h1 class="fw-bold text-danger">
                    {{ $usedVouchers }}
                </h1>

                <small class="text-muted">
                    Consumed vouchers
                </small>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    UNUSED VOUCHERS
                </h6>

                <h1 class="fw-bold text-success">
                    {{ $unusedVouchers }}
                </h1>

                <small class="text-muted">
                    Available vouchers
                </small>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    TOTAL PACKAGES
                </h6>

                <h1 class="fw-bold">
                    {{ $totalPackages }}
                </h1>

                <small class="text-muted">
                    Active internet plans
                </small>

            </div>

        </div>

    </div>

</div>

<div class="row g-4">

    <div class="col-md-4">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h4 class="fw-bold">
                    Package Management
                </h4>

                <p class="text-muted">
                    Create and manage internet plans.
                </p>

                <a href="/admin/packages"
                   class="btn btn-dark">

                    Open Packages

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h4 class="fw-bold">
                    Voucher Dashboard
                </h4>

                <p class="text-muted">
                    Review and manage generated vouchers.
                </p>

                <a href="/vouchers"
                   class="btn btn-primary">

                    Open Vouchers

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-3">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h6 class="text-muted">
                ACTIVE SESSIONS
            </h6>

            <h1 class="fw-bold text-primary">
                {{ $activeSessions }}
            </h1>

            <small class="text-muted">
                Connected hotspot users
            <td>



</td></small>

        </div>

    </div>

</div>

        </div>

    </div>
<div class="card shadow-sm border-0 mt-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="fw-bold mb-0">
                    Active Hotspot Sessions
                </h4>

                <small class="text-muted">
                    Live users connected to MikroTik
                </small>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>
<th>#</th>
                        <th>User</th>

                        <th>IP Address</th>

                        <th>MAC Address</th>

                        <th>Uptime</th>

                        <th>Server</th>
<th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($activeUsers as $user)

                    <tr>

                        <td>

                            <strong>
                                {{ $user['user'] ?? 'N/A' }}
                            </strong>

                        </td>

                        <td>
                            {{ $user['address'] ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $user['mac-address'] ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $user['uptime'] ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $user['server'] ?? 'N/A' }}
                        </td>
                        
<td>

    <a href="/admin/hotspot/disconnect/{{ $user['.id'] }}"
       class="btn btn-sm btn-danger">

        Disconnect

    </a>

</td>
                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center text-muted">

                            No active hotspot users

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
</div>

@endsection