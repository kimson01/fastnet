@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">

                PPPoE Invoices

            </h2>

            <p class="text-secondary mb-0">

                Subscription billing management

            </p>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <button type="button"
                    class="btn btn-primary rounded-3"
                    data-bs-toggle="modal"
                    data-bs-target="#createInvoiceModal">

                <i data-lucide="plus" class="me-2"></i>
                Create Invoice

            </button>

        </div>

    </div>

    <!-- FILTERS -->

    <div class="card-custom mb-4">

        <form method="GET"
              action="/admin/invoices"
              class="row g-3">

            <div class="col-md-3">

                <input type="text"
                       name="search"
                       class="form-control bg-dark text-white border-secondary"
                       placeholder="Search invoice number..."
                       value="{{ request('search') }}">

            </div>

            <div class="col-md-3">

                <select name="status"
                        class="form-select bg-dark text-white border-secondary">

                    <option value="">All Statuses</option>

                    <option value="pending"
                            {{ request('status') == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="paid"
                            {{ request('status') == 'paid' ? 'selected' : '' }}>
                        Paid
                    </option>

                    <option value="overdue"
                            {{ request('status') == 'overdue' ? 'selected' : '' }}>
                        Overdue
                    </option>

                    <option value="cancelled"
                            {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>

            </div>

            <div class="col-md-3">

                <select name="customer_id"
                        class="form-select bg-dark text-white border-secondary">

                    <option value="">All Customers</option>

                    @foreach($customers as $customer)

                    <option value="{{ $customer->id }}"
                            {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->full_name }}
                    </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <button type="submit"
                        class="btn btn-secondary w-100 rounded-3">

                    <i class="fas fa-filter me-2"></i>
                    Filter

                </button>

            </div>

        </form>

    </div>

    <!-- TABLE CARD -->

    <div class="card-custom">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Invoice</th>

                        <th>Customer</th>

                        <th>Amount</th>

                        <th>Status</th>

                        <th>Due Date</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($invoices as $invoice)

                    <tr>

                        <!-- ID -->

                        <td>

                            {{ $invoice->id }}

                        </td>

                        <!-- INVOICE NUMBER -->

                        <td>

                            <span class="badge bg-dark rounded-pill px-3 py-2">

                                {{ $invoice->invoice_number }}

                            </span>

                        </td>

                        <!-- CUSTOMER -->

                        <td>

                            {{ $invoice->pppoeCustomer->full_name ?? 'N/A' }}

                        </td>

                        <!-- AMOUNT -->

                        <td>

                            KES {{ number_format($invoice->amount, 2) }}

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if($invoice->status == 'paid')

                            <span class="badge bg-success rounded-pill px-3 py-2">
                                Paid
                            </span>

                            @elseif($invoice->status == 'pending')

                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                Pending
                            </span>

                            @elseif($invoice->status == 'overdue')

                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                Overdue
                            </span>

                            @elseif($invoice->status == 'cancelled')

                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                Cancelled
                            </span>

                            @endif

                        </td>

                        <!-- DUE DATE -->

                        <td>

                            {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <div class="btn-group">

                                <a href="/admin/invoices/{{ $invoice->id }}"
                                   class="btn btn-success btn-sm rounded-3">

                                    View

                                </a>

                                @if($invoice->status != 'paid')

                                <button type="button"
                                        class="btn btn-warning btn-sm rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editInvoiceModal"
                                        data-invoice-id="{{ $invoice->id }}"
                                        data-invoice-number="{{ $invoice->invoice_number }}"
                                        data-customer-id="{{ $invoice->pppoe_customer_id }}"
                                        data-amount="{{ $invoice->amount }}"
                                        data-due-date="{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '' }}"
                                        data-status="{{ $invoice->status }}"
                                        data-description="{{ $invoice->description }}">

                                    Edit

                                </button>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-5 text-secondary">

                            No invoices found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $invoices->links() }}

        </div>

    </div>

</div>

<!-- CREATE INVOICE MODAL -->

<div class="modal fade"
     id="createInvoiceModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Create Invoice
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <form method="POST"
                  action="/admin/invoices">

                @csrf

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label text-white">
                            PPPoE Customer <span class="text-danger">*</span>
                        </label>

                        <select name="pppoe_customer_id"
                                class="form-select bg-dark text-white border-secondary"
                                required>

                            <option value="">Select Customer</option>

                            @foreach($customers as $customer)

                            <option value="{{ $customer->id }}">
                                {{ $customer->full_name }} - {{ $customer->username }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Amount (KES) <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control bg-dark text-white border-secondary"
                               step="0.01"
                               min="0"
                               required
                               placeholder="0.00">

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Due Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="due_date"
                               class="form-control bg-dark text-white border-secondary"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Description
                        </label>

                        <textarea name="description"
                                  class="form-control bg-dark text-white border-secondary"
                                  rows="3"
                                  placeholder="Invoice description..."></textarea>

                    </div>

                </div>

                <div class="modal-footer border-secondary">

                    <button type="button"
                            class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary rounded-3">
                        <i data-lucide="save" class="me-2"></i>
                        Create Invoice
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- EDIT INVOICE MODAL -->

<div class="modal fade"
     id="editInvoiceModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold">
                    Edit Invoice
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <form method="POST"
                  id="editInvoiceForm">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <input type="hidden"
                           name="id"
                           id="editInvoiceId">

                    <div class="mb-3">

                        <label class="form-label text-white">
                            PPPoE Customer <span class="text-danger">*</span>
                        </label>

                        <select name="pppoe_customer_id"
                                id="editCustomerId"
                                class="form-select bg-dark text-white border-secondary"
                                required>

                            <option value="">Select Customer</option>

                            @foreach($customers as $customer)

                            <option value="{{ $customer->id }}">
                                {{ $customer->full_name }} - {{ $customer->username }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Amount (KES) <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="amount"
                               id="editAmount"
                               class="form-control bg-dark text-white border-secondary"
                               step="0.01"
                               min="0"
                               required
                               placeholder="0.00">

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Due Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="due_date"
                               id="editDueDate"
                               class="form-control bg-dark text-white border-secondary"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="editStatus"
                                class="form-select bg-dark text-white border-secondary"
                                required>

                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="overdue">Overdue</option>
                            <option value="cancelled">Cancelled</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Description
                        </label>

                        <textarea name="description"
                                  id="editDescription"
                                  class="form-control bg-dark text-white border-secondary"
                                  rows="3"
                                  placeholder="Invoice description..."></textarea>

                    </div>

                </div>

                <div class="modal-footer border-secondary">

                    <button type="button"
                            class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary rounded-3">
                        <i data-lucide="save" class="me-2"></i>
                        Update Invoice
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle create form submission
    const createForm = document.querySelector('#createInvoiceModal form');
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createInvoiceModal'));
                    modal.hide();
                    
                    // Show success message
                    alert(data.message);
                    
                    // Reload page to refresh table
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to create invoice'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: Failed to create invoice');
            });
        });
    }

    // Handle edit modal data population
    const editModal = document.getElementById('editInvoiceModal');
    const editForm = document.getElementById('editInvoiceForm');

    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        
        document.getElementById('editInvoiceId').value = button.dataset.invoiceId;
        document.getElementById('editCustomerId').value = button.dataset.customerId;
        document.getElementById('editAmount').value = button.dataset.amount;
        document.getElementById('editDueDate').value = button.dataset.dueDate;
        document.getElementById('editStatus').value = button.dataset.status;
        document.getElementById('editDescription').value = button.dataset.description;
        
        editForm.action = '/admin/invoices/' + button.dataset.invoiceId;
    });

    // Handle edit form submission
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editInvoiceModal'));
                    modal.hide();
                    
                    // Show success message
                    alert(data.message);
                    
                    // Reload page to refresh table
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to update invoice'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: Failed to update invoice');
            });
        });
    }
});
</script>

@endsection

