@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

       <div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="text-white">

        Voucher Management

    </h1>

    <a href="/admin/vouchers/sync"
       class="btn btn-success">

        Sync Used Vouchers

    </a>
@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif
</div>

    </div>

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <table class="table table-dark table-hover">

                <thead>

                    <tr>

                        <th>Code</th>

                        <th>Package</th>

                        <th>Customer</th>
<th>Live Status</th>
                        <th>Expires</th>

                        <th>Created</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($vouchers as $voucher)

                    <tr>

                        <td>

                            <strong>

                                {{ $voucher->code }}

                            </strong>

                        </td>

                        <td>

                            {{ $voucher->package->name ?? 'N/A' }}

                        </td>
<td>

    @if($voucher->customer)

        {{ $voucher->customer->name }}

    @else

        Walk-in Customer

    @endif

</td>
                        <td>
                            

    @if(
        in_array(
            $voucher->code,
            $onlineUsers
        )
    )

        <span class="badge bg-success">

            Online

        </span>

    @elseif(
        $voucher->status == 'expired'
    )

        <span class="badge bg-danger">

            Expired

        </span>

    @else

        <span class="badge bg-secondary">

            Offline

        </span>

    @endif

</td>

                        <td>

                            {{ $voucher->expires_at }}

                        </td>

                        <td>

                            {{ $voucher->created_at }}

                        </td>

                        <td>

                            <a href="/admin/vouchers/{{ $voucher->id }}"
                               class="btn btn-sm btn-info">

                                View

                            </a>

                            <a href="/admin/vouchers/delete/{{ $voucher->id }}"
                               class="btn btn-sm btn-danger">

                                Delete

                            </a>
<a href="/admin/vouchers/print/{{ $voucher->id }}"
   class="btn btn-sm btn-success"
   target="_blank">

    Print

</a>
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center">

                            No vouchers found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
<script>

    setTimeout(() => {

        location.reload();

    }, 30000);

</script>
@endsection