@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="text-white">

            Active Hotspot Sessions

        </h1>

        <a href="/admin/hotspot/sessions"
           class="btn btn-primary">

            Refresh

        </a>

    </div>

    <!-- SUCCESS -->

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <!-- SUMMARY CARDS -->

    <div class="row mb-4">

        <!-- USERS -->

        <div class="col-md-3">

            <div class="card bg-primary text-white shadow border-0">

                <div class="card-body">

                    <h6>

                        Online Users

                    </h6>

                    <h2>

                        {{ $totalUsers }}

                    </h2>

                </div>

            </div>

        </div>

        <!-- DOWNLOAD -->

        <div class="col-md-3">

            <div class="card bg-success text-white shadow border-0">

                <div class="card-body">

                    <h6>

                        Total Download

                    </h6>

                    <h2>

                        {{ number_format(
                            $totalDownload
                            / 1024 / 1024,
                            2
                        ) }} MB

                    </h2>

                </div>

            </div>

        </div>

        <!-- UPLOAD -->

        <div class="col-md-3">

            <div class="card bg-warning text-dark shadow border-0">

                <div class="card-body">

                    <h6>

                        Total Upload

                    </h6>

                    <h2>

                        {{ number_format(
                            $totalUpload
                            / 1024 / 1024,
                            2
                        ) }} MB

                    </h2>

                </div>

            </div>

        </div>

        <!-- TOTAL -->

        <div class="col-md-3">

            <div class="card bg-danger text-white shadow border-0">

                <div class="card-body">

                    <h6>

                        Total Traffic

                    </h6>

                    <h2>

                        {{ number_format(
                            $totalTraffic
                            / 1024 / 1024,
                            2
                        ) }} MB

                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- SESSIONS TABLE -->

    <div class="card bg-dark border-0 shadow">

        <div class="card-body">

            <table class="table table-dark table-hover">

                <thead>

                    <tr>
<th>#</th>
                        <th>User</th>

                        <th>IP Address</th>

                        <th>MAC Address</th>
<th>Device</th>
                        <th>Uptime</th>

                        <th>Server</th>

                        <th>Download</th>

                        <th>Upload</th>

                        <th>Total Usage</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($sessions as $index => $session)
                    <tr>
<td>

    @if($index == 0)

        🥇

    @elseif($index == 1)

        🥈

    @elseif($index == 2)

        🥉

    @else

        {{ $index + 1 }}

    @endif

</td>
                        <!-- USER -->

                        <td>

                            {{ $session['user'] ?? 'N/A' }}

                        </td>

                        <!-- IP -->

                        <td>

                            {{ $session['address'] ?? 'N/A' }}

                        </td>

                        <!-- MAC -->

                        <td>

                            {{ $session['mac-address'] ?? 'N/A' }}

                        </td>
<td>

    @php

        $mac =
            strtoupper(
                substr(
                    $session['mac-address']
                    ?? '',
                    0,
                    8
                )
            );

    @endphp

    @if(str_contains($mac, 'DC:FB'))

        📱 Android

    @elseif(str_contains($mac, 'AC:BC'))

        🍎 iPhone

    @elseif(str_contains($mac, '08:00'))

        💻 VirtualBox / Kali

    @elseif(str_contains($mac, '3C:52'))

        💻 Dell Laptop

    @else

        🌐 Unknown

    @endif

</td>
                        <!-- UPTIME -->

                        <td>

                            {{ $session['uptime'] ?? 'N/A' }}

                        </td>

                        <!-- SERVER -->

                        <td>

                            {{ $session['server'] ?? 'N/A' }}

                        </td>

                        <!-- DOWNLOAD -->

                        <td>

                            {{ number_format(
                                ($session['bytes-out'] ?? 0)
                                / 1024 / 1024,
                                2
                            ) }} MB

                        </td>

                        <!-- UPLOAD -->

                        <td>

                            {{ number_format(
                                ($session['bytes-in'] ?? 0)
                                / 1024 / 1024,
                                2
                            ) }} MB

                        </td>

                        <!-- TOTAL -->

                        <td>

                            {{ number_format(
                                (
                                    ($session['bytes-in'] ?? 0)
                                    +
                                    ($session['bytes-out'] ?? 0)
                                )
                                / 1024 / 1024,
                                2
                            ) }} MB

                        </td>

                        <!-- ACTIONS -->

                        <td>

                            <a href="/admin/hotspot/disconnect/{{ $session['.id'] }}"
                               class="btn btn-sm btn-danger">

                                Disconnect

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="9"
                            class="text-center">

                            No active sessions

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection