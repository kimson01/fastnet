@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Activity Logs
            </h2>

            <p class="text-secondary mb-0">
                Monitor administrator actions, system events and dashboard activities.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button class="btn btn-success rounded-3 px-4">

                <i data-lucide="refresh-cw"></i>

                Refresh Logs

            </button>

        </div>

    </div>

    <!-- SUMMARY CARDS -->

    <div class="row g-4 mb-4">

        <!-- TOTAL LOGS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL LOGS
                </small>

                <h2 class="fw-bold text-white">

                    {{ $logs->total() }}

                </h2>

            </div>

        </div>

        <!-- ADMIN ACTIONS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    ADMIN ACTIONS
                </small>

                <h2 class="fw-bold text-success">

                    {{ $adminActions }}

                </h2>

            </div>

        </div>

        <!-- SYSTEM EVENTS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    SYSTEM EVENTS
                </small>

                <h2 class="fw-bold text-warning">

                    {{ $systemEvents }}

                </h2>

            </div>

        </div>

    </div>

    <!-- LOGS TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    System Activity Timeline
                </h5>

                <small class="text-secondary">
                    Real-time administrator actions and system monitoring logs
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search logs..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- RESPONSIVE TABLE -->

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Administrator</th>

                        <th>Action</th>

                        <th>Description</th>

                        <th>IP Address</th>

                        <th>Time</th>

                        <th width="120">
                            Details
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($logs as $index => $log)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">

                                {{ $index + 1 }}

                            </span>

                        </td>

                        <!-- ADMIN -->

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-success bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                     style="
                                        width:45px;
                                        height:45px;
                                     ">

                                    <i data-lucide="shield"
                                       class="text-success"
                                       style="
                                            width:20px;
                                            height:20px;
                                       "></i>

                                </div>

                                <div>

                                    <div class="fw-semibold text-white">

                                        {{ $log->user->name ?? 'System' }}

                                    </div>

                                    <small class="text-secondary">

                                        {{ $log->user ? 'Administrator Action' : 'Automated System Event' }}

                                    </small>

                                </div>

                            </div>

                        </td>

                        <!-- ACTION -->

                        <td>

                            <span class="badge bg-success rounded-pill px-3 py-2">

                                {{ $log->action }}

                            </span>

                        </td>

                        <!-- DESCRIPTION -->

                        <td>

                            <span class="text-light">

                                {{ $log->description }}

                            </span>

                        </td>

                        <!-- IP -->

                        <td>

                            <span class="badge bg-dark border border-secondary rounded-pill px-3 py-2">

                                {{ $log->ip_address }}

                            </span>

                        </td>

                        <!-- TIME -->

                        <td>

                            <small class="text-secondary">

                                {{ $log->created_at }}

                            </small>

                        </td>

                        <!-- DETAILS -->

                        <td>

                            <button class="btn btn-sm btn-primary rounded-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logModal{{ $log->id }}">

                                <i data-lucide="eye"></i>

                            </button>

                        </td>

                    </tr>

                    <!-- LOG DETAILS MODAL -->

                    <div class="modal fade"
                         id="logModal{{ $log->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Activity Log Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <!-- ADMIN -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    ADMINISTRATOR
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $log->user->name ?? 'System' }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- ACTION -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    ACTION TYPE
                                                </small>

                                                <div class="fw-semibold text-success">

                                                    {{ $log->action }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- DESCRIPTION -->

                                        <div class="col-12">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    DESCRIPTION
                                                </small>

                                                <div class="fw-semibold text-light">

                                                    {{ $log->description }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- IP -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    IP ADDRESS
                                                </small>

                                                <div class="fw-semibold text-warning">

                                                    {{ $log->ip_address }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- TIME -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    CREATED TIME
                                                </small>

                                                <div class="fw-semibold text-info">

                                                    {{ $log->created_at }}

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

                            No activity logs found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->

        <div class="d-flex justify-content-center mt-4">

            {{ $logs->links() }}

        </div>

    </div>

</div>

<script>

    lucide.createIcons();

</script>

@endsection
