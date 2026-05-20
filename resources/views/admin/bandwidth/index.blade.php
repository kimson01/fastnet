@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">
                Bandwidth Rules
            </h2>

            <p class="text-secondary mb-0">
                Manage MikroTik speed limits, traffic shaping and internet bandwidth profiles.
            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button class="btn btn-success rounded-3 px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#addRuleModal">

                <i data-lucide="plus"></i>

                Add Rule

            </button>

        </div>

    </div>

    <!-- SUMMARY CARDS -->

    <div class="row g-4 mb-4">

        <!-- TOTAL RULES -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    TOTAL RULES
                </small>

                <h2 class="fw-bold text-white">

                    {{ $totalRules }}

                </h2>

            </div>

        </div>

        <!-- ACTIVE SPEED PROFILES -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    ACTIVE PROFILES
                </small>

                <h2 class="fw-bold text-success">

                    {{ $activeRules }}

                </h2>

            </div>

        </div>

        <!-- HIGH PRIORITY -->

        <div class="col-12 col-md-4">

            <div class="card-custom h-100">

                <small class="text-secondary d-block mb-2">
                    HIGH PRIORITY RULES
                </small>

                <h2 class="fw-bold text-warning">

                    {{ $highPriorityRules }}

                </h2>

            </div>

        </div>

    </div>

    <!-- RULES TABLE -->

    <div class="card-custom">

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

            <div>

                <h5 class="fw-bold text-white mb-1">
                    MikroTik Bandwidth Profiles
                </h5>

                <small class="text-secondary">
                    Upload, download and queue management rules
                </small>

            </div>

            <div>

                <input type="text"
                       class="form-control"
                       placeholder="Search bandwidth rules..."
                       style="max-width:250px;">

            </div>

        </div>

        <!-- RESPONSIVE TABLE -->

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Rule Name</th>

                        <th>Upload</th>

                        <th>Download</th>

                        <th>MikroTik Rate</th>

                        <th>Priority</th>

                        <th>Status</th>

                        <th width="200">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($rules as $index => $rule)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            <span class="badge bg-secondary rounded-pill px-3 py-2">

                                {{ $index + 1 }}

                            </span>

                        </td>

                        <!-- RULE -->

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-success bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                                     style="
                                        width:45px;
                                        height:45px;
                                     ">

                                    <i data-lucide="gauge"
                                       class="text-success"
                                       style="
                                            width:20px;
                                            height:20px;
                                       "></i>

                                </div>

                                <div>

                                    <div class="fw-semibold text-white">

                                        {{ $rule->name }}

                                    </div>

                                    <small class="text-secondary">

                                        MikroTik Queue Rule

                                    </small>

                                </div>

                            </div>

                        </td>

                        <!-- UPLOAD -->

                        <td>

                            <span class="badge bg-warning rounded-pill px-3 py-2 text-dark">

                                {{ $rule->upload_speed }}

                            </span>

                        </td>

                        <!-- DOWNLOAD -->

                        <td>

                            <span class="badge bg-success rounded-pill px-3 py-2">

                                {{ $rule->download_speed }}

                            </span>

                        </td>

                        <!-- MIKROTIK RATE -->

                        <td>

                            <span class="fw-bold text-info">

                                {{ $rule->mikrotik_rate }}

                            </span>

                        </td>

                        <!-- PRIORITY -->

                        <td>

                            @if($rule->priority == 'high')

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    High

                                </span>

                            @elseif($rule->priority == 'medium')

                                <span class="badge bg-warning rounded-pill px-3 py-2 text-dark">

                                    Medium

                                </span>

                            @else

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    Low

                                </span>

                            @endif

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if($rule->is_active)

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

                                <button class="btn btn-sm btn-primary rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ruleModal{{ $rule->id }}">

                                    <i data-lucide="eye"></i>

                                </button>

                                <!-- EDIT -->

                                <button type="button"
                                        class="btn btn-sm btn-warning rounded-3 text-dark"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editRuleModal{{ $rule->id }}">

                                    <i data-lucide="pencil"></i>

                                </button>

                                <!-- DELETE -->

                                <button type="button"
                                        class="btn btn-sm btn-danger rounded-3 js-confirm-action"
                                        data-action="/admin/bandwidth-rules/{{ $rule->id }}"
                                        data-method="DELETE"
                                        data-title="Delete Bandwidth Rule"
                                        data-message="Delete {{ $rule->name }}? Packages using this rule may be affected."
                                        data-confirm-label="Delete Rule"
                                        data-confirm-class="btn-danger">

                                    <i data-lucide="trash-2"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                    <!-- RULE MODAL -->

                    <div class="modal fade"
                         id="ruleModal{{ $rule->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <div class="modal-header border-secondary">

                                    <h5 class="modal-title fw-bold">
                                        Bandwidth Rule Details
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row g-3">

                                        <!-- RULE NAME -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    RULE NAME
                                                </small>

                                                <div class="fw-semibold text-white">

                                                    {{ $rule->name }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- MIKROTIK RATE -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    MIKROTIK RATE
                                                </small>

                                                <div class="fw-semibold text-info">

                                                    {{ $rule->mikrotik_rate }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- UPLOAD -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    UPLOAD SPEED
                                                </small>

                                                <div class="fw-semibold text-warning">

                                                    {{ $rule->upload_speed }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- DOWNLOAD -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    DOWNLOAD SPEED
                                                </small>

                                                <div class="fw-semibold text-success">

                                                    {{ $rule->download_speed }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- PRIORITY -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    PRIORITY
                                                </small>

                                                <div class="fw-semibold text-danger text-capitalize">

                                                    {{ $rule->priority }}

                                                </div>

                                            </div>

                                        </div>

                                        <!-- STATUS -->

                                        <div class="col-md-6">

                                            <div class="card-custom h-100">

                                                <small class="text-secondary d-block mb-2">
                                                    STATUS
                                                </small>

                                                <div class="fw-semibold text-success">

                                                    {{ $rule->is_active ? 'Active' : 'Disabled' }}

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal fade"
                         id="editRuleModal{{ $rule->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content bg-dark text-white border border-secondary rounded-4">

                                <form method="POST"
                                      action="/admin/bandwidth-rules/{{ $rule->id }}">

                                    @csrf

                                    @method('PUT')

                                    <div class="modal-header border-secondary">

                                        <h5 class="modal-title fw-bold">
                                            Edit Bandwidth Rule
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
                                                    Rule Name
                                                </label>

                                                <input type="text"
                                                       name="name"
                                                       value="{{ $rule->name }}"
                                                       class="form-control"
                                                       required>

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">
                                                    Priority
                                                </label>

                                                <input type="number"
                                                       name="priority"
                                                       value="{{ $rule->priority }}"
                                                       class="form-control">

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">
                                                    Upload Speed
                                                </label>

                                                <input type="text"
                                                       name="upload_speed"
                                                       value="{{ $rule->upload_speed }}"
                                                       class="form-control"
                                                       required>

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">
                                                    Download Speed
                                                </label>

                                                <input type="text"
                                                       name="download_speed"
                                                       value="{{ $rule->download_speed }}"
                                                       class="form-control"
                                                       required>

                                            </div>

                                            <div class="col-12">

                                                <label class="form-label">
                                                    Notes
                                                </label>

                                                <textarea name="notes"
                                                          class="form-control"
                                                          rows="3">{{ $rule->notes }}</textarea>

                                            </div>

                                            <div class="col-12">

                                                <div class="form-check form-switch">

                                                    <input class="form-check-input"
                                                           type="checkbox"
                                                           name="is_active"
                                                           value="1"
                                                           {{ $rule->is_active ? 'checked' : '' }}>

                                                    <label class="form-check-label">
                                                        Active
                                                    </label>

                                                </div>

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

                        <td colspan="8"
                            class="text-center py-5 text-secondary">

                            No bandwidth rules found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $rules->links() }}

        </div>

    </div>

</div>

<!-- ADD RULE MODAL -->

<div class="modal fade"
     id="addRuleModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Add Bandwidth Rule
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form id="addRuleForm"
                  method="POST"
                  action="/admin/bandwidth-rules">

                @csrf

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Rule Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required
                                   placeholder="Enter rule name">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Priority
                            </label>

                            <input type="number"
                                   name="priority"
                                   class="form-control"
                                   value="8">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Upload Speed <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="upload_speed"
                                   id="upload_speed"
                                   class="form-control"
                                   placeholder="5M"
                                   onkeyup="updateRate()"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Download Speed <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="download_speed"
                                   id="download_speed"
                                   class="form-control"
                                   placeholder="10M"
                                   onkeyup="updateRate()"
                                   required>

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                MikroTik Rate
                            </label>

                            <input type="text"
                                   id="mikrotik_rate"
                                   name="mikrotik_rate"
                                   class="form-control"
                                   readonly
                                   placeholder="Auto-generated">

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                Notes
                            </label>

                            <textarea name="notes"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Additional notes..."></textarea>

                        </div>

                        <div class="col-12">

                            <div class="form-check form-switch">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       value="1"
                                       checked>

                                <label class="form-check-label">
                                    Active
                                </label>

                            </div>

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

                        Save Rule

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>
function updateRate()
{
    let up = document.getElementById('upload_speed').value;
    let down = document.getElementById('download_speed').value;

    document.getElementById('mikrotik_rate').value = up + '/' + down;
}

document.addEventListener('DOMContentLoaded', function() {
    // Add form submission
    document.getElementById('addRuleForm').addEventListener('submit', function(e) {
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
                bootstrap.Modal.getInstance(document.getElementById('addRuleModal')).hide();
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>

@endsection
