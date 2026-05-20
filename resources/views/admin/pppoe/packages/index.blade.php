@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                PPPoE Packages
            </h2>

            <p class="text-secondary mb-0">
                Manage subscriber internet plans and MikroTik PPP profiles.
            </p>

        </div>

        <button class="btn btn-success rounded-3 px-4"
                data-bs-toggle="modal"
                data-bs-target="#addPackageModal">

            <i data-lucide="plus"></i>

            Add Package

        </button>

    </div>

    <!-- SUCCESS -->

    @if(session('success'))

    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">

        {{ session('success') }}

    </div>

    @endif

    <!-- TABLE -->

    <div class="card-custom">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Package</th>

                        <th>Price</th>

                        <th>Speed</th>

                        <th>Validity</th>

                        <th>MikroTik Profile</th>

                        <th>Status</th>

                        <th width="180">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($packages as $index => $package)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">

                                {{ $index + 1 }}

                            </span>

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            <div>

                                <div class="fw-semibold text-white">

                                    {{ $package->name }}

                                </div>

                                <small class="text-secondary">

                                    PPPoE Internet Plan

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

                            <span class="badge bg-success rounded-pill px-3 py-2">

                                {{ optional($package->bandwidthRule)->mikrotik_rate }}

                            </span>

                        </td>

                        <!-- VALIDITY -->

                        <td>

                            <span class="text-warning fw-semibold">

                                {{ $package->validity_days }} Days

                            </span>

                        </td>

                        <!-- PROFILE -->

                        <td>

                            <span class="text-info">

                                {{ $package->mikrotik_profile }}

                            </span>

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if($package->is_active)

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    Active

                                </span>

                            @else

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    Disabled

                                </span>

                            @endif

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                <!-- VIEW -->

                                <button class="btn btn-sm btn-primary rounded-3 action-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#packageModal{{ $package->id }}">

                                    <i data-lucide="eye"></i>

                                </button>

                                <!-- EDIT -->

                                <button type="button"
                                        class="btn btn-sm btn-warning rounded-3 action-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPackageModal"
                                        data-package-id="{{ $package->id }}">

                                    <i data-lucide="pencil"></i>

                                </button>

                                <!-- DELETE -->

                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-3 js-confirm-action"
                                        data-action="/admin/pppoe/packages/delete/{{ $package->id }}"
                                        data-method="DELETE"
                                        data-title="Delete PPPoE Package"
                                        data-message="Delete {{ $package->name }}? Existing customer history will remain."
                                        data-confirm-label="Delete Package"
                                        data-confirm-class="btn-danger">

                                    <i data-lucide="trash-2"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8"
                            class="text-center py-5 text-secondary">

                            No PPPoE packages found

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

<!-- ADD PACKAGE MODAL -->

<div class="modal fade"
     id="addPackageModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Add PPPoE Package
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST"
                  action="/admin/pppoe/packages">

                @csrf

                <div class="modal-body">

                    <div class="row g-3">

                        <!-- NAME -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Package Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PRICE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Price
                            </label>

                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- BANDWIDTH -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Bandwidth Rule
                            </label>

                            <select name="bandwidth_rule_id"
                                    class="form-select">

                                <option value="">
                                    Select Rule
                                </option>

                                @foreach($rules as $rule)

                                <option value="{{ $rule->id }}">

                                    {{ $rule->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- PROFILE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                MikroTik Profile
                            </label>

                            <input type="text"
                                   name="mikrotik_profile"
                                   class="form-control">

                        </div>

                        <!-- VALIDITY -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Validity Days
                            </label>

                            <input type="number"
                                   name="validity_days"
                                   class="form-control"
                                   required>

                        </div>

                    </div>

                </div>

                <div class="modal-footer border-secondary">

                    <button type="button"
                            class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">

                        Close

                    </button>

                    <button type="submit"
                            class="btn btn-success rounded-3">

                        Create Package

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- VIEW MODALS -->

@foreach($packages as $package)

<div class="modal fade"
     id="packageModal{{ $package->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    PPPoE Package Details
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
                                PACKAGE
                            </small>

                            <h5 class="fw-bold text-white mb-0">
                                {{ $package->name }}
                            </h5>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card-custom">

                            <small class="text-secondary d-block mb-2">
                                PRICE
                            </small>

                            <h5 class="fw-bold text-success mb-0">
                                KES {{ number_format($package->price) }}
                            </h5>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card-custom">

                            <small class="text-secondary d-block mb-2">
                                SPEED
                            </small>

                            <span class="badge bg-success rounded-pill px-3 py-2">
                                {{ optional($package->bandwidthRule)->mikrotik_rate }}
                            </span>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card-custom">

                            <small class="text-secondary d-block mb-2">
                                VALIDITY
                            </small>

                            <span class="text-warning fw-semibold">
                                {{ $package->validity_days }} Days
                            </span>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card-custom">

                            <small class="text-secondary d-block mb-2">
                                MIKROTIK PROFILE
                            </small>

                            <span class="text-info">
                                {{ $package->mikrotik_profile }}
                            </span>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card-custom">

                            <small class="text-secondary d-block mb-2">
                                STATUS
                            </small>

                            @if($package->is_active)

                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger rounded-pill px-3 py-2">
                                    Disabled
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <div class="modal-footer border-secondary">

                <button type="button"
                        class="btn btn-secondary rounded-3"
                        data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>

</div>

@endforeach

<!-- EDIT PACKAGE MODAL -->

<div class="modal fade"
     id="editPackageModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Edit PPPoE Package
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form id="editPackageForm"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row g-3">

                        <!-- NAME -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Package Name
                            </label>

                            <input type="text"
                                   id="edit_name"
                                   name="name"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PRICE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Price
                            </label>

                            <input type="number"
                                   id="edit_price"
                                   name="price"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- BANDWIDTH -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Bandwidth Rule
                            </label>

                            <select id="edit_bandwidth_rule_id"
                                    name="bandwidth_rule_id"
                                    class="form-select">

                                <option value="">
                                    Select Rule
                                </option>

                            </select>

                        </div>

                        <!-- PROFILE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                MikroTik Profile
                            </label>

                            <input type="text"
                                   id="edit_mikrotik_profile"
                                   name="mikrotik_profile"
                                   class="form-control">

                        </div>

                        <!-- VALIDITY -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Validity Days
                            </label>

                            <input type="number"
                                   id="edit_validity_days"
                                   name="validity_days"
                                   class="form-control"
                                   required>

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

                        Update Package

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit button click handler
    document.querySelectorAll('[data-bs-target="#editPackageModal"]').forEach(button => {
        button.addEventListener('click', function() {
            const packageId = this.getAttribute('data-package-id');

            fetch(`/admin/pppoe/packages/${packageId}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_name').value = data.package.name;
                    document.getElementById('edit_price').value = data.package.price;
                    document.getElementById('edit_mikrotik_profile').value = data.package.mikrotik_profile || '';
                    document.getElementById('edit_validity_days').value = data.package.validity_days;

                    const select = document.getElementById('edit_bandwidth_rule_id');
                    select.innerHTML = '<option value="">Select Rule</option>';
                    data.rules.forEach(rule => {
                        const option = document.createElement('option');
                        option.value = rule.id;
                        option.textContent = rule.name;
                        if (rule.id === data.package.bandwidth_rule_id) {
                            option.selected = true;
                        }
                        select.appendChild(option);
                    });

                    document.getElementById('editPackageForm').action = `/admin/pppoe/packages/${packageId}`;
                });
        });
    });

    // Edit form submission
    document.getElementById('editPackageForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editPackageModal')).hide();
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Add form submission
    document.querySelector('#addPackageModal form').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('addPackageModal')).hide();
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>

@endsection
