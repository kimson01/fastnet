@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="alert alert-dark border border-secondary rounded-4 mb-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

            <div>

                <h5 class="text-white mb-1">
                    Router Status
                </h5>

                <small class="text-secondary">
                    MikroTik connection health
                </small>

            </div>

            @if($routerOnline)

                <span class="badge bg-success px-3 py-2 align-self-start align-self-md-center">
                    ONLINE
                </span>

            @else

                <span class="badge bg-danger px-3 py-2 align-self-start align-self-md-center">
                    OFFLINE
                </span>

            @endif

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>

    @endif

    <div class="card bg-dark border-0 shadow-lg rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                <div>

                    <h3 class="fw-bold text-white mb-1">
                        System Settings
                    </h3>

                    <p class="text-secondary mb-0">
                        Configure FastNet core services
                    </p>

                </div>

            </div>

            <div class="row g-4 mb-4">

                <div class="col-sm-6 col-xl-3">

                    <div class="card bg-black border-secondary rounded-4 h-100">

                        <div class="card-body">

                            <small class="text-secondary">
                                Router Status
                            </small>

                            <h4 class="fw-bold mt-2 mb-0">

                                @if($routerOnline)

                                    <span class="text-success">
                                        ONLINE
                                    </span>

                                @else

                                    <span class="text-danger">
                                        OFFLINE
                                    </span>

                                @endif

                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-sm-6 col-xl-3">

                    <div class="card bg-black border-secondary rounded-4 h-100">

                        <div class="card-body">

                            <small class="text-secondary">
                                PPPoE Customers
                            </small>

                            <h4 class="fw-bold text-info mt-2 mb-0">
                                {{ $totalCustomers }}
                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-sm-6 col-xl-3">

                    <div class="card bg-black border-secondary rounded-4 h-100">

                        <div class="card-body">

                            <small class="text-secondary">
                                Hotspot Vouchers
                            </small>

                            <h4 class="fw-bold text-warning mt-2 mb-0">
                                {{ $totalVouchers }}
                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-sm-6 col-xl-3">

                    <div class="card bg-black border-danger rounded-4 h-100">

                        <div class="card-body">

                            <small class="text-secondary">
                                Failed Syncs
                            </small>

                            <h4 class="fw-bold text-danger mt-2 mb-0">
                                {{ $failedCustomers + $failedVouchers }}
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

            <div class="card bg-black border-danger rounded-4 mb-4">

                <div class="card-body">

                    <h5 class="text-danger fw-bold mb-4">
                        Sync Health
                    </h5>

                    <div class="row g-3">

                        <div class="col-sm-6 col-xl-3">

                            <div class="p-3 rounded-3 bg-dark h-100">

                                <small class="text-secondary">
                                    Failed PPPoE
                                </small>

                                <h3 class="text-danger fw-bold mt-2 mb-0">
                                    {{ $failedCustomers }}
                                </h3>

                            </div>

                        </div>

                        <div class="col-sm-6 col-xl-3">

                            <div class="p-3 rounded-3 bg-dark h-100">

                                <small class="text-secondary">
                                    Failed Vouchers
                                </small>

                                <h3 class="text-danger fw-bold mt-2 mb-0">
                                    {{ $failedVouchers }}
                                </h3>

                            </div>

                        </div>

                        <div class="col-sm-6 col-xl-3">

                            <div class="p-3 rounded-3 bg-dark h-100">

                                <small class="text-secondary">
                                    Pending PPPoE
                                </small>

                                <h3 class="text-warning fw-bold mt-2 mb-0">
                                    {{ $pendingCustomers }}
                                </h3>

                            </div>

                        </div>

                        <div class="col-sm-6 col-xl-3">

                            <div class="p-3 rounded-3 bg-dark h-100">

                                <small class="text-secondary">
                                    Pending Vouchers
                                </small>

                                <h3 class="text-warning fw-bold mt-2 mb-0">
                                    {{ $pendingVouchers }}
                                </h3>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <form method="POST" action="/admin/settings">

                @csrf

                <div class="row g-4">

                    <div class="col-lg-6">

                        <div class="card bg-black border-secondary rounded-4 h-100">

                            <div class="card-body">

                                <h5 class="text-success fw-bold mb-4">
                                    MikroTik Settings
                                </h5>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        Router Host
                                    </label>

                                    <input type="text"
                                           name="mikrotik_host"
                                           value="{{ setting('mikrotik_host') }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        API Username
                                    </label>

                                    <input type="text"
                                           name="mikrotik_user"
                                           value="{{ setting('mikrotik_user') }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        API Password
                                    </label>

                                    <input type="password"
                                           name="mikrotik_password"
                                           value="{{ setting('mikrotik_password') }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div>

                                    <label class="form-label text-light">
                                        API Port
                                    </label>

                                    <input type="number"
                                           name="mikrotik_port"
                                           value="{{ setting('mikrotik_port', 8728) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="card bg-black border-secondary rounded-4 h-100">

                            <div class="card-body">

                                <h5 class="text-info fw-bold mb-4">
                                    Sync Settings
                                </h5>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        Retry Attempts
                                    </label>

                                    <input type="number"
                                           name="sync_retries"
                                           value="{{ setting('sync_retries', 3) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        Retry Delay (seconds)
                                    </label>

                                    <input type="number"
                                           name="sync_retry_delay"
                                           value="{{ setting('sync_retry_delay', 1) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        Cache Duration (minutes)
                                    </label>

                                    <input type="number"
                                           name="cache_duration"
                                           value="{{ setting('cache_duration', 5) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div class="form-check form-switch mb-3">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="auto_sync"
                                           value="1"
                                           {{ setting('auto_sync') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Enable Auto Sync
                                    </label>

                                </div>

                                <div class="form-check form-switch mb-3">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="auto_reconcile"
                                           value="1"
                                           {{ setting('auto_reconcile') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Enable Reconciliation
                                    </label>

                                </div>

                                <div class="form-check form-switch mb-3">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="auto_suspend"
                                           value="1"
                                           {{ setting('auto_suspend') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Auto Suspend Expired Users
                                    </label>

                                </div>

                                <div>

                                    <label class="form-label text-light">
                                        Sync Chunk Size
                                    </label>

                                    <input type="number"
                                           name="sync_chunk_size"
                                           value="{{ setting('sync_chunk_size', 100) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="card bg-black border-danger rounded-4 h-100">

                            <div class="card-body">

                                <h5 class="text-danger fw-bold mb-4">
                                    Emergency Controls
                                </h5>

                                <div class="form-check form-switch mb-3">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="maintenance_mode"
                                           value="1"
                                           {{ setting('maintenance_mode') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Maintenance Mode
                                    </label>

                                </div>

                                <div class="form-check form-switch mb-3">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="disable_all_syncs"
                                           value="1"
                                           {{ setting('disable_all_syncs') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Disable All Syncs
                                    </label>

                                </div>

                                <div class="form-check form-switch mb-3">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="freeze_expiry_engine"
                                           value="1"
                                           {{ setting('freeze_expiry_engine') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Freeze Expiry Engine
                                    </label>

                                </div>

                                <div class="form-check form-switch">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="disable_voucher_generation"
                                           value="1"
                                           {{ setting('disable_voucher_generation') ? 'checked' : '' }}>

                                    <label class="form-check-label text-light">
                                        Disable Voucher Generation
                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="card bg-black border-warning rounded-4 h-100">

                            <div class="card-body">

                                <h5 class="text-warning fw-bold mb-4">
                                    Router Health
                                </h5>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        API Timeout (seconds)
                                    </label>

                                    <input type="number"
                                           name="api_timeout"
                                           value="{{ setting('api_timeout', 3) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div class="mb-3">

                                    <label class="form-label text-light">
                                        Reconnect Delay
                                    </label>

                                    <input type="number"
                                           name="reconnect_delay"
                                           value="{{ setting('reconnect_delay', 1) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                                <div>

                                    <label class="form-label text-light">
                                        Health Check Interval
                                    </label>

                                    <input type="number"
                                           name="health_check_interval"
                                           value="{{ setting('health_check_interval', 5) }}"
                                           class="form-control bg-dark text-white border-secondary">

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="mt-4 text-end">

                    <button type="submit" class="btn btn-success px-4 rounded-3">
                        Save Settings
                    </button>

                </div>

            </form>

        </div>

    </div>

    <div class="card bg-dark border-0 shadow-lg rounded-4">

        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                <div>

                    <h5 class="text-primary fw-bold mb-1">
                        Live Actions
                    </h5>

                    <small class="text-secondary">
                        Run real-time infrastructure operations
                    </small>

                </div>

            </div>

            <div class="row g-3">

                <div class="col-sm-6 col-xl-3">

                        <button type="button"
                                class="btn btn-success w-100 rounded-3 py-3 js-confirm-action"
                                data-action="/admin/settings/full-sync"
                                data-method="POST"
                                data-title="Run Full Sync"
                                data-message="Run a full MikroTik sync now? This may take a moment."
                                data-confirm-label="Run Full Sync"
                                data-confirm-class="btn-success">

                            <i data-lucide="refresh-cw"></i>

                            <div class="mt-2">
                                Full Sync
                            </div>

                        </button>

                </div>

                <div class="col-sm-6 col-xl-3">

                        <button type="button"
                                class="btn btn-warning w-100 rounded-3 py-3 text-dark js-confirm-action"
                                data-action="/admin/settings/reconcile"
                                data-method="POST"
                                data-title="Reconcile Router"
                                data-message="Compare FastNet records with MikroTik state and reconcile differences?"
                                data-confirm-label="Reconcile"
                                data-confirm-class="btn-warning">

                            <i data-lucide="shield-check"></i>

                            <div class="mt-2">
                                Reconcile Router
                            </div>

                        </button>

                </div>

                <div class="col-sm-6 col-xl-3">

                        <button type="button"
                                class="btn btn-info w-100 rounded-3 py-3 text-dark js-confirm-action"
                                data-action="/admin/settings/retry-syncs"
                                data-method="POST"
                                data-title="Retry Failed Syncs"
                                data-message="Retry all failed MikroTik sync operations now?"
                                data-confirm-label="Retry Syncs"
                                data-confirm-class="btn-info">

                            <i data-lucide="rotate-ccw"></i>

                            <div class="mt-2">
                                Retry Failed
                            </div>

                        </button>

                </div>

                <div class="col-sm-6 col-xl-3">

                        <button type="button"
                                class="btn btn-danger w-100 rounded-3 py-3 js-confirm-action"
                                data-action="/admin/settings/clear-cache"
                                data-method="POST"
                                data-title="Flush Cache"
                                data-message="Clear FastNet cached config, routes, and views?"
                                data-confirm-label="Flush Cache"
                                data-confirm-class="btn-danger">

                            <i data-lucide="trash-2"></i>

                            <div class="mt-2">
                                Flush Cache
                            </div>

                        </button>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection
