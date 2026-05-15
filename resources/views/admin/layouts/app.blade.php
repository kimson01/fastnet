<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        FastNet ISP Admin

    </title>

    <!-- VITE -->

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <!-- LUCIDE ICONS -->

    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body class="bg-light">

<div class="d-flex">

    <!-- SIDEBAR -->

    <div class="bg-dark text-white p-3 vh-100"
         style="width:260px; overflow-y:auto;">

        <!-- LOGO -->

        <h3 class="mb-4 fw-bold">

            FastNet ISP

        </h3>

        <!-- NAVIGATION -->

        <ul class="nav flex-column">

            <!-- DASHBOARD -->

            <li class="nav-item mb-2">

                <a href="/admin"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="layout-dashboard"></i>

                    <span>

                        Dashboard

                    </span>

                </a>

            </li>

            <!-- HOTSPOT -->

            <small class="text-secondary mt-3 mb-2">

                HOTSPOT

            </small>

            <li class="nav-item mb-2">

                <a href="/admin/vouchers"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="ticket"></i>

                    <span>

                        Voucher Dashboard

                    </span>

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="/admin/vouchers/bulk"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="layers"></i>

                    <span>

                        Bulk Vouchers

                    </span>

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="/admin/hotspot/sessions"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="wifi"></i>

                    <span>

                        Active Sessions

                    </span>

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="/admin/hotspot/history"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="history"></i>

                    <span>

                        Session History

                    </span>

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="/admin/packages"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="package"></i>

                    <span>

                        Packages

                    </span>

                </a>

            </li>

            <!-- CRM -->

            <small class="text-secondary mt-3 mb-2">

                CRM & BILLING

            </small>

            <li class="nav-item mb-2">

                <a href="/admin/customers"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="users"></i>

                    <span>

                        Customers

                    </span>

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="/admin/payments"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="credit-card"></i>

                    <span>

                        Payments

                    </span>

                </a>

            </li>

            <!-- NETWORK -->

            <small class="text-secondary mt-3 mb-2">

                NETWORK

            </small>

            <li class="nav-item mb-2">

                <a href="#"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="network"></i>

                    <span>

                        PPPoE Clients

                    </span>

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="#"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="gauge"></i>

                    <span>

                        Bandwidth Rules

                    </span>

                </a>

            </li>

            <!-- SYSTEM -->

            <small class="text-secondary mt-3 mb-2">

                SYSTEM

            </small>
<li class="nav-item mb-2">

    <a href="/admin/users"
       class="nav-link text-white d-flex align-items-center gap-2">

        <i data-lucide="shield"></i>

        <span>

            Admin Management

        </span>

    </a>

</li>
          <li class="nav-item mb-2">

    <a href="/admin/logs"
       class="nav-link text-white d-flex align-items-center gap-2">

        <i data-lucide="scroll-text"></i>

        <span>

            Logs

        </span>

    </a>

</li>

            <li class="nav-item mb-2">

                <a href="#"
                   class="nav-link text-white d-flex align-items-center gap-2">

                    <i data-lucide="settings"></i>

                    <span>

                        Settings

                    </span>

                </a>

            </li>

        </ul>

    </div>

    <!-- MAIN CONTENT -->

    <div class="flex-grow-1 p-4">

        <!-- TOPBAR -->

        <div class="bg-white shadow-sm rounded p-3 mb-4">

            <div class="d-flex justify-content-between align-items-center">

                <!-- TITLE -->

                <div>

                    <h4 class="mb-0">

                        FastNet Administration

                    </h4>

                </div>

                <!-- USER INFO -->

                <div class="d-flex align-items-center gap-3">

                    <!-- ROLE -->

                    <span class="badge bg-dark">

                        {{ auth()->user()->role ?? 'staff' }}

                    </span>

                    <!-- USERNAME -->

                    <strong>

                        {{ auth()->user()->name }}

                    </strong>

                    <!-- LOGOUT -->

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button class="btn btn-danger btn-sm">

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- PAGE CONTENT -->

        <div class="bg-white shadow-sm rounded p-4">

            @yield('content')

        </div>

    </div>

</div>

<!-- LUCIDE INIT -->

<script>

    lucide.createIcons();

</script>

</body>

</html>