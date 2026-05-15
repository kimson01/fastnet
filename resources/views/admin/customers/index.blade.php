@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-white">

            Customers

        </h1>

        <a href="/admin/customers/create"
           class="btn btn-success">

            Add Customer

        </a>

    </div>

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <table class="table table-dark table-hover">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Name</th>

                        <th>Phone</th>

                        <th>Package</th>

                        <th>Status</th>

                        <th>Expires</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($customers as $customer)

                    <tr>

                        <td>

                            {{ $customer->id }}

                        </td>

                        <td>

                            {{ $customer->full_name }}

                        </td>

                        <td>

                            {{ $customer->phone }}

                        </td>
                        <td>
<a href="/admin/customers/{{ $customer->id }}"
   class="btn btn-sm btn-primary">

    View

</a>
                        </td>

                        <td>

                            {{ $customer->package->name ?? 'N/A' }}

                        </td>

                        <td>

                            @if($customer->status == 'active')

                                <span class="badge bg-success">

                                    Active

                                </span>

                            @elseif($customer->status == 'inactive')

                                <span class="badge bg-secondary">

                                    Inactive

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Suspended

                                </span>

                            @endif

                        </td>

                        <td>

                            {{ $customer->expires_at }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center">

                            No customers found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection