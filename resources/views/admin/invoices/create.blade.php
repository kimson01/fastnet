@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white mb-1">

                Create Invoice

            </h2>

            <p class="text-secondary mb-0">

                Generate new PPPoE customer invoice

            </p>

        </div>

        <a href="/admin/invoices"
           class="btn btn-secondary rounded-3">

            <i class="fas fa-arrow-left me-2"></i>
            Back to Invoices

        </a>

    </div>

    <!-- FORM CARD -->

    <div class="card-custom">

        <div class="card-body p-5">

            <form method="POST"
                  action="/admin/invoices">

                @csrf

                <!-- CUSTOMER -->

                <div class="mb-4">

                    <label class="form-label text-white">
                        PPPoE Customer <span class="text-danger">*</span>
                    </label>

                    <select name="pppoe_customer_id"
                            class="form-select bg-dark text-white border-secondary @error('pppoe_customer_id') is-invalid @enderror"
                            required>

                        <option value="">Select Customer</option>

                        @foreach($customers as $customer)

                        <option value="{{ $customer->id }}"
                                {{ old('pppoe_customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->full_name }} - {{ $customer->username }}
                        </option>

                        @endforeach

                    </select>

                    @error('pppoe_customer_id')

                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>

                    @enderror

                </div>

                <!-- AMOUNT -->

                <div class="mb-4">

                    <label class="form-label text-white">
                        Amount (KES) <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="amount"
                           class="form-control bg-dark text-white border-secondary @error('amount') is-invalid @enderror"
                           step="0.01"
                           min="0"
                           value="{{ old('amount') }}"
                           required
                           placeholder="0.00">

                    @error('amount')

                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>

                    @enderror

                </div>

                <!-- DUE DATE -->

                <div class="mb-4">

                    <label class="form-label text-white">
                        Due Date <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="due_date"
                           class="form-control bg-dark text-white border-secondary @error('due_date') is-invalid @enderror"
                           value="{{ old('due_date') }}"
                           required>

                    @error('due_date')

                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>

                    @enderror

                </div>

                <!-- DESCRIPTION -->

                <div class="mb-4">

                    <label class="form-label text-white">
                        Description
                    </label>

                    <textarea name="description"
                              class="form-control bg-dark text-white border-secondary @error('description') is-invalid @enderror"
                              rows="3"
                              placeholder="Invoice description...">{{ old('description') }}</textarea>

                    @error('description')

                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>

                    @enderror

                </div>

                <!-- SUBMIT -->

                <div class="d-flex justify-content-end gap-2">

                    <a href="/admin/invoices"
                       class="btn btn-secondary rounded-3">

                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary rounded-3">

                        <i class="fas fa-save me-2"></i>
                        Create Invoice

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection