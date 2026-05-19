@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                PPPoE Customers
            </h2>

            <p class="text-secondary mb-0">
                Manage subscriber accounts, MikroTik PPP secrets and internet packages.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <!-- ADD CUSTOMER BUTTON -->

            <button class="btn btn-success rounded-3 px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#addCustomerModal">

                <i data-lucide="user-plus"></i>

                Add PPPoE Customer

            </button>

        </div>

    </div>

    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">

        {{ session('success') }}

    </div>

    @endif

    <!-- SUMMARY CARDS -->

    <div class="row g-4 mb-4">

        <!-- TOTAL -->

        <div class="col-12 col-md-3">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL CUSTOMERS
                </small>

                <h2 class="fw-bold text-white">

                    {{ $totalCustomers }}

                </h2>

            </div>

        </div>

        <!-- ACTIVE -->

        <div class="col-12 col-md-3">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    ACTIVE USERS
                </small>

                <h2 class="fw-bold text-success">

                    {{ $activeCustomers }}

                </h2>

            </div>

        </div>

        <!-- MIKROTIK SYNC -->

        <div class="col-12 col-md-3">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    MIKROTIK SYNCED
                </small>

                <h2 class="fw-bold text-info">

                    {{ $syncedCustomers }}

                </h2>

            </div>

        </div>

        <!-- EXPIRED -->

        <div class="col-12 col-md-3">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    EXPIRED
                </small>

                <h2 class="fw-bold text-danger">

                    {{ $expiredCustomers }}

                </h2>

            </div>

        </div>

    </div>

    <!-- CUSTOMERS TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    Subscriber Accounts
                </h5>

                <small class="text-secondary">
                    PPPoE subscriber management and MikroTik integration
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search subscribers..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Customer</th>

                        <th>Username</th>

                        <th>Package</th>

                        <th>Speed</th>

                        <th>Status</th>

                        <th>MikroTik</th>

                        <th>Expires</th>

                        <th width="220">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($customers as $index => $customer)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">

                                {{ $index + 1 }}

                            </span>

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-success bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                     style="
                                        width:45px;
                                        height:45px;
                                     ">

                                    <i data-lucide="user"
                                       class="text-success"
                                       style="
                                            width:20px;
                                            height:20px;
                                       "></i>

                                </div>

                                <div>

                                    <div class="fw-semibold text-white">

                                        {{ $customer->full_name }}

                                    </div>

                                    <small class="text-secondary">

                                        {{ $customer->phone }}

                                    </small>

                                </div>

                            </div>

                        </td>

                        <!-- USERNAME -->

                        <td>

                            <span class="badge bg-dark border border-secondary rounded-pill px-3 py-2">

                                {{ $customer->username }}

                            </span>

                        </td>

                        <!-- PACKAGE -->

                        <td>

                            <div>

                                <div class="fw-semibold text-white">

                                    {{ $customer->pppoePackage->name ?? 'N/A' }}

                                </div>

                                <small class="text-secondary">

                                    {{ $customer->router_name }}

                                </small>

                            </div>

                        </td>

                        <!-- SPEED -->

                        <td>

                            <span class="badge bg-success rounded-pill px-3 py-2">

                                {{ optional(optional($customer->pppoePackage)->bandwidthRule)->mikrotik_rate }}

                            </span>

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if($customer->pppoe_active)

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    Active

                                </span>

                            @else

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    Disabled

                                </span>

                            @endif

                        </td>

                        <!-- MIKROTIK -->

                        <td>

                            @if($customer->mikrotik_synced)

                                <span class="badge bg-info rounded-pill px-3 py-2">

                                    Synced

                                </span>

                            @else

                                <span class="badge bg-warning rounded-pill px-3 py-2 text-dark">

                                    Pending

                                </span>

                            @endif

                        </td>

                        <!-- EXPIRES -->

                        <td>

                            <small class="text-secondary">

                                {{ $customer->expires_at }}

                            </small>

                        </td>

                        <!-- ACTIONS -->

                  <td>

    <div class="d-flex align-items-center gap-2 flex-nowrap">

        <!-- VIEW -->

        <button type="button"
                class="btn btn-primary btn-sm rounded-3 action-btn"
                data-bs-toggle="modal"
                data-bs-target="#customerModal{{ $customer->id }}">

            <i data-lucide="eye"></i>

        </button>

        <!-- EDIT -->

        <button type="button"
                class="btn btn-warning btn-sm rounded-3 action-btn"
                data-bs-toggle="modal"
                data-bs-target="#editCustomer{{ $customer->id }}">

            <i data-lucide="pencil"></i>

        </button>

        <!-- SYNC -->

        <button type="button"
                class="btn btn-success btn-sm rounded-3 action-btn d-flex align-items-center justify-content-center js-confirm-action"
                data-action="/admin/pppoe/customers/sync/{{ $customer->id }}"
                data-method="POST"
                data-title="Sync PPPoE Customer"
                data-message="Queue MikroTik sync for {{ $customer->full_name }}?"
                data-confirm-label="Queue Sync"
                data-confirm-class="btn-success">

            <i data-lucide="router"></i>

        </button>

        <!-- DELETE -->

        <button type="button"
                class="btn btn-danger btn-sm rounded-3 action-btn d-flex align-items-center justify-content-center js-confirm-action"
                data-action="/admin/pppoe/customers/delete/{{ $customer->id }}"
                data-method="DELETE"
                data-title="Delete PPPoE Customer"
                data-message="Delete subscriber {{ $customer->full_name }}?"
                data-confirm-label="Delete Subscriber"
                data-confirm-class="btn-danger">

            <i data-lucide="trash-2"></i>

        </button>

    </div>

</td>
                  
                    </tr>
<div class="modal fade"
     id="editCustomer{{ $customer->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form method="POST"
              action="/admin/pppoe/customers/update/{{ $customer->id }}">

            @csrf

            @method('PUT')

            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                <!-- HEADER -->

                <div class="modal-header border-secondary">

                    <h5 class="modal-title fw-bold">

                        Edit PPPoE Customer

                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <!-- BODY -->

                <div class="modal-body">

                    <input type="text"
                           name="full_name"
                           value="{{ $customer->full_name }}"
                           class="form-control mb-3">

                    <input type="text"
                           name="phone"
                           value="{{ $customer->phone }}"
                           class="form-control mb-3">

                    <input type="text"
                           name="username"
                           value="{{ $customer->username }}"
                           class="form-control mb-3">

                </div>

                <!-- FOOTER -->

                <div class="modal-footer border-secondary">

                    <button type="button"
        class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="btn btn-success">

                        Update Customer

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
                    <!-- DETAILS MODAL -->

                    <div class="modal fade"
                         id="customerModal{{ $customer->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        PPPoE Subscriber Details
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
                                                    CUSTOMER
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $customer->full_name }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    PHONE
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $customer->phone }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    USERNAME
                                                </small>

                                                <div class="fw-semibold text-success">

                                                    {{ $customer->username }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    PASSWORD
                                                </small>

                                                <div class="fw-semibold text-warning">

                                                    {{ $customer->password }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    PACKAGE
                                                </small>

                                                <div class="fw-semibold text-info">

                                                    {{ $customer->pppoePackage->name ?? 'N/A' }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="card-custom">

                                                <small class="text-secondary d-block mb-2">
                                                    SPEED
                                                </small>

                                                <div class="fw-semibold text-success">

                                                    {{ optional(optional($customer->pppoePackage)->bandwidthRule)->mikrotik_rate }}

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

                        <td colspan="9"
                            class="text-center py-5 text-secondary">

                            No PPPoE customers found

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

<!-- ADD CUSTOMER MODAL -->

<div class="modal fade"
     id="addCustomerModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Add PPPoE Customer
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST"
                  action="/admin/pppoe/customers">

                @csrf

                <div class="modal-body">

                    <div class="row g-3">

                        <!-- NAME -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PHONE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- USERNAME -->

                        <div class="col-md-6">

                            <label class="form-label">
                                PPP Username
                            </label>

                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PASSWORD -->

                        <div class="col-md-6">

                            <label class="form-label">
                                PPP Password
                            </label>

                            <input type="text"
                                   name="password"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PACKAGE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                PPPoE Package
                            </label>

                            <select name="pppoe_package_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Package
                                </option>

                                @foreach($packages as $package)

                                <option value="{{ $package->id }}">

                                    {{ $package->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- ROUTER -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Router Name
                            </label>

                            <input type="text"
                                   name="router_name"
                                   class="form-control">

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

                        Create Customer

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection
