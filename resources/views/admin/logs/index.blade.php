@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>

            Activity Logs

        </h1>

    </div>

    <!-- TABLE -->

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Admin</th>

                        <th>Action</th>

                        <th>Description</th>

                        <th>IP Address</th>

                        <th>Time</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($logs as $index => $log)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            {{ $index + 1 }}

                        </td>

                        <!-- ADMIN -->

                        <td>

                            {{ $log->user->name ?? 'System' }}

                        </td>

                        <!-- ACTION -->

                        <td>

                            <span class="badge bg-dark">

                                {{ $log->action }}

                            </span>

                        </td>

                        <!-- DESCRIPTION -->

                        <td>

                            {{ $log->description }}

                        </td>

                        <!-- IP -->

                        <td>

                            {{ $log->ip_address }}

                        </td>

                        <!-- TIME -->

                        <td>

                            {{ $log->created_at }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center">

                            No logs found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

            <!-- PAGINATION -->

            <div class="mt-4">

                {{ $logs->links() }}

            </div>

        </div>

    </div>

</div>

@endsection