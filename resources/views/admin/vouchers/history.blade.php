@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-white">

            Session History

        </h1>

        <a href="/admin/hotspot/history"
           class="btn btn-primary rounded-3">

            Refresh

        </a>

    </div>

    <!-- HISTORY TABLE -->

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <table class="table table-dark table-hover">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Voucher</th>

                        <th>IP Address</th>

                        <th>MAC Address</th>

                        <th>Uptime</th>

                        <th>Download</th>

                        <th>Upload</th>

                        <th>Total Usage</th>

                        <th>Login Time</th>

                        <th>Logout Time</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($histories as $index => $history)

                    <tr>

                        <!-- NUMBER -->

                        <td>

                            {{ $index + 1 }}

                        </td>

                        <!-- VOUCHER -->

                        <td>

                            <strong>

                                {{ $history->voucher_code }}

                            </strong>

                        </td>

                        <!-- IP -->

                        <td>

                            {{ $history->ip_address }}

                        </td>

                        <!-- MAC -->

                        <td>

                            {{ $history->mac_address }}

                        </td>

                        <!-- UPTIME -->

                        <td>

                            {{ $history->uptime }}

                        </td>

                        <!-- DOWNLOAD -->

                        <td>

                            {{ number_format(
                                $history->bytes_out
                                / 1024 / 1024,
                                2
                            ) }} MB

                        </td>

                        <!-- UPLOAD -->

                        <td>

                            {{ number_format(
                                $history->bytes_in
                                / 1024 / 1024,
                                2
                            ) }} MB

                        </td>

                        <!-- TOTAL -->

                        <td>

                            {{ number_format(
                                (
                                    $history->bytes_in
                                    +
                                    $history->bytes_out
                                )
                                / 1024 / 1024,
                                2
                            ) }} MB

                        </td>

                        <!-- LOGIN -->

                        <td>

                            {{ $history->login_time }}

                        </td>

                        <!-- LOGOUT -->

                        <td>

                            {{ $history->logout_time }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="10"
                            class="text-center">

                            No session history found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">

            {{ $histories->links() }}

        </div>

    </div>

</div>

@endsection
