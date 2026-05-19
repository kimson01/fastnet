
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Active Hotspot Sessions
            </h2>

            <p class="text-secondary mb-0">
                Monitor connected hotspot users, traffic usage and active devices.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="/admin/hotspot/sessions"
               class="btn btn-primary rounded-3 px-4">

                <i data-lucide="refresh-cw"></i>

                Refresh

            </a>

        </div>

    </div>

    <!-- SUCCESS ALERT -->

    @if(session('success'))

    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">

        {{ session('success') }}

    </div>

    @endif

    <!-- SUMMARY CARDS -->

    <div class="row g-4 mb-4">

        <!-- USERS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card-custom h-100">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-secondary d-block mb-2">
                            ONLINE USERS
                        </small>

                        <h2 class="fw-bold text-white mb-1">
                            {{ $totalUsers }}
                        </h2>

                    </div>

                    <div class="bg-success bg-opacity-25 rounded-3 p-3">
                        <i data-lucide="users" class="text-success"></i>
                    </div>

                </div>

            </div>

        </div>

        <!-- DOWNLOAD -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card-custom h-100">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-secondary d-block mb-2">
                            TOTAL DOWNLOAD
                        </small>

                        <h4 class="fw-bold text-success mb-1">
                            {{ number_format($totalDownload / 1024 / 1024, 2) }} MB
                        </h4>

                    </div>

                    <div class="bg-success bg-opacity-25 rounded-3 p-3">
                        <i data-lucide="download" class="text-success"></i>
                    </div>

                </div>

            </div>

        </div>

        <!-- UPLOAD -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card-custom h-100">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-secondary d-block mb-2">
                            TOTAL UPLOAD
                        </small>

                        <h4 class="fw-bold text-warning mb-1">
                            {{ number_format($totalUpload / 1024 / 1024, 2) }} MB
                        </h4>

                    </div>

                    <div class="bg-warning bg-opacity-25 rounded-3 p-3">
                        <i data-lucide="upload" class="text-warning"></i>
                    </div>

                </div>

            </div>

        </div>

        <!-- TRAFFIC -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card-custom h-100">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <small class="text-secondary d-block mb-2">
                            TOTAL TRAFFIC
                        </small>

                        <h4 class="fw-bold text-danger mb-1">
                            {{ number_format($totalTraffic / 1024 / 1024, 2) }} MB
                        </h4>

                    </div>

                    <div class="bg-danger bg-opacity-25 rounded-3 p-3">
                        <i data-lucide="activity" class="text-danger"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- SESSIONS TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    Connected Devices
                </h5>

                <small class="text-secondary">
                    Real-time hotspot session monitoring
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search sessions..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- RESPONSIVE TABLE -->

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>MAC Address</th>
                        <th>Device</th>
                        <th>Uptime</th>
                        <th>Server</th>
                        <th>Download</th>
                        <th>Upload</th>
                        <th>Total Usage</th>
                        <th width="170">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($sessions as $index => $session)

                    <tr>

                        <!-- RANK -->

                        <td>

                            @if($index == 0)
                                🥇
                            @elseif($index == 1)
                                🥈
                            @elseif($index == 2)
                                🥉
                            @else
                                <span class="text-secondary">
                                    {{ $index + 1 }}
                                </span>
                            @endif

                        </td>

                        <!-- USER -->

                        <td>

                            <div class="fw-semibold text-white">
                                {{ $session['user'] ?? 'N/A' }}
                            </div>

                        </td>

                        <!-- IP -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                {{ $session['address'] ?? 'N/A' }}
                            </span>

                        </td>

                        <!-- MAC -->

                        <td>

                            <small class="text-secondary">
                                {{ $session['mac-address'] ?? 'N/A' }}
                            </small>

                        </td>

                        <!-- DEVICE -->

                        <td>

                            <div class="d-flex align-items-center gap-2">

                                <i data-lucide="smartphone"
                                   class="text-success"
                                   style="width:18px;height:18px;"></i>

                                <span class="text-light">
                                    {{ $session['device'] ?? 'Unknown Device' }}
                                </span>

                            </div>

                        </td>

                        <!-- UPTIME -->

                        <td>

                            <span class="badge bg-success rounded-pill px-3 py-2">
                                {{ $session['uptime'] ?? 'N/A' }}
                            </span>

                        </td>

                        <!-- SERVER -->

                        <td>

                            <span class="text-secondary">
                                {{ $session['server'] ?? 'N/A' }}
                            </span>

                        </td>

                        <!-- DOWNLOAD -->

                        <td>

                            <span class="text-success fw-semibold">
                                {{ number_format(($session['bytes-out'] ?? 0) / 1024 / 1024, 2) }} MB
                            </span>

                        </td>

                        <!-- UPLOAD -->

                        <td>

                            <span class="text-warning fw-semibold">
                                {{ number_format(($session['bytes-in'] ?? 0) / 1024 / 1024, 2) }} MB
                            </span>

                        </td>

                        <!-- TOTAL -->

                        <td>

                            <span class="fw-bold text-white">
                                {{ number_format((($session['bytes-in'] ?? 0) + ($session['bytes-out'] ?? 0)) / 1024 / 1024, 2) }} MB
                            </span>

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                <!-- DETAILS -->

                                <button class="btn btn-sm btn-primary rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#sessionModal{{ $index }}">

                                    <i data-lucide="eye"></i>

                                </button>

                                <!-- DISCONNECT -->

                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-3 js-confirm-action"
                                        data-action="/admin/hotspot/disconnect/{{ $session['.id'] ?? '' }}"
                                        data-method="POST"
                                        data-title="Disconnect Hotspot User"
                                        data-message="Disconnect {{ $session['user'] ?? 'this user' }} from the hotspot now?"
                                        data-confirm-label="Disconnect"
                                        data-confirm-class="btn-danger">

                                    <i data-lucide="wifi-off"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                    <!-- DETAILS MODAL -->

                    <div class="modal fade"
                         id="sessionModal{{ $index }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Session Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    USERNAME
                                                </small>

                                                <div class="fw-semibold text-white">
                                                    {{ $session['user'] ?? 'N/A' }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    IP ADDRESS
                                                </small>

                                                <div class="fw-semibold text-white">
                                                    {{ $session['address'] ?? 'N/A' }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    MAC ADDRESS
                                                </small>

                                                <div class="fw-semibold text-white">
                                                    {{ $session['mac-address'] ?? 'N/A' }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    SESSION UPTIME
                                                </small>

                                                <div class="fw-semibold text-success">
                                                    {{ $session['uptime'] ?? 'N/A' }}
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

                        <td colspan="11"
                            class="text-center py-5 text-secondary">

                            No active hotspot sessions found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $sessions->links() }}

        </div>

    </div>

</div>

<script>

    lucide.createIcons();

    setTimeout(() => {

        location.reload();

    }, 30000);

</script>

@endsection
