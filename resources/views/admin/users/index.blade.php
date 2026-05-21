@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Admin Management
            </h2>

            <p class="text-secondary mb-0">
                Manage system administrators, roles and dashboard access permissions.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button class="btn btn-success rounded-3 px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#addAdminModal">

                <i data-lucide="user-plus"></i>

                Add Admin

            </button>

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

        <!-- TOTAL ADMINS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL ADMINS
                </small>

                <h2 class="fw-bold text-white">

                    {{ $totalAdmins }}

                </h2>

            </div>

        </div>

        <!-- SUPER ADMINS -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    SUPER ADMINS
                </small>

                <h2 class="fw-bold text-danger">

                    {{ $superAdmins }}

                </h2>

            </div>

        </div>

        <!-- STAFF -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    STAFF USERS
                </small>

                <h2 class="fw-bold text-success">

                    {{ $branchAdmins }}

                </h2>

            </div>

        </div>

    </div>

    <!-- ADMINS TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    System Administrators
                </h5>

                <small class="text-secondary">
                    Dashboard users, system permissions and administrator access
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search admins..."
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

                        <th>Email Address</th>

                        <th>Role</th>

                        <th>Created</th>

                        <th width="220">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($admins as $index => $admin)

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

                                        {{ $admin->name }}

                                    </div>

                                    <small class="text-secondary">

                                        System Administrator

                                    </small>

                                </div>

                            </div>

                        </td>

                        <!-- EMAIL -->

                        <td>

                            <span class="text-light">

                                {{ $admin->email }}

                            </span>

                        </td>

                        <!-- ROLE -->

                        <td>

                            @if($admin->role == 'super_admin')

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    Super Admin

                                </span>

                            @else

                                <span class="badge bg-primary rounded-pill px-3 py-2">

                                    Staff

                                </span>

                            @endif

                        </td>

                        <!-- CREATED -->

                        <td>

                            <small class="text-secondary">

                                {{ $admin->created_at }}

                            </small>

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                <!-- VIEW -->

                                <button class="btn btn-sm btn-primary rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#adminModal{{ $admin->id }}">

                                    <i data-lucide="eye"></i>

                                </button>

                                <!-- EDIT -->

                                <button type="button"
                                        class="btn btn-sm btn-warning rounded-3 text-dark"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editAdminModal{{ $admin->id }}">

                                    <i data-lucide="pencil"></i>

                                </button>

                                <!-- DELETE -->

                                @if(auth()->id() != $admin->id)

                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-3 js-confirm-action"
                                        data-action="/admin/users/delete/{{ $admin->id }}"
                                        data-method="DELETE"
                                        data-title="Delete Admin"
                                        data-message="Delete admin {{ $admin->name }}? This account will no longer be able to access FastNet."
                                        data-confirm-label="Delete Admin"
                                        data-confirm-class="btn-danger">

                                    <i data-lucide="trash-2"></i>

                                </button>

                                @else

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    Current User

                                </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                    <!-- ADMIN DETAILS MODAL -->

                    <div class="modal fade"
                         id="adminModal{{ $admin->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Administrator Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <!-- NAME -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    FULL NAME
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $admin->name }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- EMAIL -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    EMAIL ADDRESS
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $admin->email }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- ROLE -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    SYSTEM ROLE
                                                </small>

                                                <div class="fw-semibold text-success text-capitalize">

                                                    {{ str_replace('_', ' ', $admin->role) }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- CREATED -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    CREATED DATE
                                                </small>

                                                <div class="fw-semibold text-warning">

                                                    {{ $admin->created_at }}

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal fade"
                         id="editAdminModal{{ $admin->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <form method="POST"
                                      action="/admin/users/update/{{ $admin->id }}">

                                    @csrf

                                    @method('PUT')

                                    <div class="modal-header border-secondary">

                                        <h5 class="modal-title fw-bold">
                                            Edit Administrator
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
                                                    Full Name
                                                </label>

                                                <input type="text"
                                                       name="name"
                                                       value="{{ $admin->name }}"
                                                       class="form-control"
                                                       required>

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">
                                                    Email
                                                </label>

                                                <input type="email"
                                                       name="email"
                                                       value="{{ $admin->email }}"
                                                       class="form-control"
                                                       required>

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">
                                                    Role
                                                </label>

                                                <select name="role"
                                                        class="form-select"
                                                        required>

                                                    <option value="super_admin"
                                                            {{ $admin->role == 'super_admin' ? 'selected' : '' }}>
                                                        Super Admin
                                                    </option>

                                                    <option value="branch_admin"
                                                            {{ $admin->role == 'branch_admin' ? 'selected' : '' }}>
                                                        Branch Admin
                                                    </option>

                                                </select>

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">
                                                    New Password
                                                </label>

                                                <input type="password"
                                                       name="password"
                                                       class="form-control"
                                                       placeholder="Leave blank to keep current password">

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
                                            Save Changes
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-5 text-secondary">

                            No admins found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $admins->links() }}

        </div>

    </div>

</div>

<!-- ADD ADMIN MODAL -->

<div class="modal fade"
     id="addAdminModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Add Administrator
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form id="addAdminForm"
                  method="POST"
                  action="/admin/users/store">

                @csrf

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Role
                            </label>

                            <select name="role"
                                    class="form-select"
                                    required>

                                <option value="branch_admin">
                                    Staff
                                </option>

                                <option value="super_admin">
                                    Super Admin
                                </option>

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

                        Create Admin

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add form submission
    document.getElementById('addAdminForm').addEventListener('submit', function(e) {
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
                bootstrap.Modal.getInstance(document.getElementById('addAdminModal')).hide();
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>

@endsection
