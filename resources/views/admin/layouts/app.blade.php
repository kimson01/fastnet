
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>
        FastNet ISP Admin
    </title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Lucide Icons -->

    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Vite -->

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>

        body {
            background: #0b0b0b;
            color: white;
            font-family: 'Figtree', sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #111111;
            border-right: 1px solid #1f1f1f;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999;
            overflow-y: auto;
            transition: all 0.3s ease;
        }
/* SCROLLBAR */

.sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #00c853;
    border-radius: 20px;
}

.sidebar::-webkit-scrollbar-track {
    background: #0b0b0b;
}
        .sidebar .nav-link {
            color: #d1d5db;
            padding: 12px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 6px;
            transition: 0.2s ease;
            font-size: 15px;
        }

        .sidebar .nav-link:hover {
            background: #1a1a1a;
            color: #00c853;
        }

        .sidebar .nav-link.active {
            background: #00c853;
            color: white;
        }

        .sidebar-title {
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 25px;
            margin-bottom: 12px;
            padding-left: 15px;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: 0.3s ease;
        }

        .topbar {
            background: #111111;
            border-bottom: 1px solid #1f1f1f;
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .content-area {
            padding: 20px;
        }

        .card-custom {
            background: #151515;
            border: 1px solid #222;
            border-radius: 18px;
            padding: 20px;
        }

        .table {
            color: #e5e7eb;
        }

        .table thead {
            background: #1b1b1b;
        }

        .table td,
        .table th {
            border-color: #222;
            vertical-align: middle;
        }

        .btn-primary {
            background: #00c853;
            border: none;
        }

        .btn-primary:hover {
            background: #00b34a;
        }

        .form-control,
        .form-select {
            background: #111111;
            border: 1px solid #222;
            color: white;
        }

        .form-control:focus,
        .form-select:focus {
            background: #111111;
            color: white;
            border-color: #00c853;
            box-shadow: none;
        }

        .mobile-toggle {
            display: none;
        }

        .pagination {
            margin-bottom: 0;
            gap: 6px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .pagination .page-link {
            min-width: 38px;
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            color: #e5e7eb;
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            box-shadow: none;
            line-height: 1;
        }

        .pagination .page-link:hover,
        .pagination .page-link:focus {
            color: #ffffff;
            background: #1f1f1f;
            border-color: #00c853;
            box-shadow: none;
        }

        .pagination .page-item.active .page-link {
            color: #ffffff;
            background: #00c853;
            border-color: #00c853;
        }

        .pagination .page-item.disabled .page-link {
            color: #6b7280;
            background: #151515;
            border-color: #222222;
        }

        nav[role="navigation"] svg,
        .pagination svg {
            width: 16px;
            height: 16px;
        }

        nav[role="navigation"] p,
        nav[role="navigation"] span,
        nav[role="navigation"] a {
            color: #d1d5db;
        }

        nav[role="navigation"] > div:first-child {
            display: none;
        }

        nav[role="navigation"] > div:last-child {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        nav[role="navigation"] > div:last-child > div:first-child,
        nav[role="navigation"] > div:last-child > div:last-child {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 991px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.6);
                z-index: 998;
                display: none;
            }

            .sidebar-overlay.show {
                display: block;
            }

        }

    </style>

</head>

<body>

<!-- MOBILE OVERLAY -->

<div class="sidebar-overlay"
     id="sidebarOverlay"
     onclick="closeSidebar()">
</div>

<!-- SIDEBAR -->

<div class="sidebar p-3"
     id="sidebar">

    <!-- LOGO -->

    <!-- LOGO -->

<div class="d-flex align-items-center gap-3 p-3 border-bottom border-secondary">

    <img src="{{ asset('images/icon.png') }}"
         alt="FastNet Logo"
         style="
            width:45px;
            height:45px;
            object-fit:contain;
         ">

    <div>

        <h5 class="text-white fw-bold mb-0">

            FastNet

        </h5>

        <small class="text-secondary">

            ISP Solutions

        </small>

    </div>

</div>

    <!-- DASHBOARD -->

    <a href="/admin"
       class="nav-link {{ request()->is('admin') ? 'active' : '' }}">

        <i data-lucide="layout-dashboard"></i>

        Dashboard

    </a>

    <!-- HOTSPOT -->

    <div class="sidebar-title">
        HOTSPOT
    </div>

    <a href="/admin/vouchers"
       class="nav-link">

        <i data-lucide="ticket"></i>

        Vouchers

    </a>

    <a href="/admin/hotspot/sessions"
       class="nav-link">

        <i data-lucide="wifi"></i>

        Active Sessions

    </a>

    <a href="/admin/packages"
       class="nav-link">

        <i data-lucide="package"></i>

        Packages

    </a>

    <!-- CRM -->

    <div class="sidebar-title">
        CRM & BILLING
    </div>

   <div class="sidebar-title">
    PPPoE
</div>

<a href="/admin/pppoe/customers"
   class="nav-link">

    <i data-lucide="users"></i>

    PPPoE Customers

</a>
<a href="/admin/invoices"
   class="nav-link">

    <i data-lucide="receipt"></i>

    Invoices

</a>
<a href="/admin/pppoe/packages"
   class="nav-link">

    <i data-lucide="package"></i>

    PPPoE Packages

</a>

<a href="/admin/pppoe/sessions"
   class="nav-link">

    <i data-lucide="router"></i>

    PPPoE Sessions

</a>
    <a href="/admin/payments"
       class="nav-link">

        <i data-lucide="credit-card"></i>

        Payments

    </a>

    <!-- NETWORK -->

    <div class="sidebar-title">
        NETWORK
    </div>

    <a href="/admin/bandwidth-rules"
       class="nav-link">

        <i data-lucide="gauge"></i>

        Bandwidth Rules

    </a>

    <!-- SYSTEM -->

    <div class="sidebar-title">
        SYSTEM
    </div>
<a href="/admin/settings" class="nav-link">
    <i data-lucide="settings"></i>
    Settings
</a>
    <a href="/admin/users"
       class="nav-link">

        <i data-lucide="shield"></i>

        Admin Users

    </a>

    <a href="/admin/logs"
       class="nav-link">

        <i data-lucide="file-clock"></i>

        Activity Logs

    </a>

    <!-- LOGOUT -->

    <div class="mt-4">

            <button type="button"
                    class="btn btn-danger w-100 rounded-3 py-2 js-confirm-action"
                    data-action="{{ route('logout') }}"
                    data-method="POST"
                    data-title="Logout"
                    data-message="End your current admin session and return to the login page?"
                    data-confirm-label="Logout"
                    data-confirm-class="btn-danger">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

    </div>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

    <!-- TOPBAR -->

    <div class="topbar d-flex align-items-center justify-content-between">

        <div class="d-flex align-items-center gap-3">

            <button class="btn btn-dark mobile-toggle"
                    onclick="openSidebar()">

                <i class="bi bi-list"></i>

            </button>

            <h5 class="m-0 fw-bold">
                FastNet ISP System
            </h5>

        </div>

        <div>

            <span class="text-secondary small">
                {{ auth()->user()->name ?? 'Admin' }}
            </span>

        </div>

    </div>

    <!-- PAGE CONTENT -->

    <div class="content-area">

        @yield('content')

    </div>

</div>

<div class="modal fade"
     id="adminConfirmModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content bg-dark text-white border border-secondary rounded-4">

            <div class="modal-header border-secondary">

                <h5 class="modal-title fw-bold"
                    id="adminConfirmTitle">
                    Confirm Action
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <p class="text-secondary mb-0"
                   id="adminConfirmMessage">
                    Are you sure you want to continue?
                </p>

            </div>

            <div class="modal-footer border-secondary">

                <button type="button"
                        class="btn btn-secondary rounded-3"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <form method="POST"
                      id="adminConfirmForm">

                    @csrf

                    <input type="hidden"
                           name="_method"
                           id="adminConfirmMethod"
                           value="POST">

                    <button type="submit"
                            class="btn btn-danger rounded-3"
                            id="adminConfirmButton">
                        Continue
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- SCRIPTS -->

<script>

    lucide.createIcons();

    function openSidebar() {

        document
            .getElementById('sidebar')
            .classList.add('show');

        document
            .getElementById('sidebarOverlay')
            .classList.add('show');
    }

    function closeSidebar() {

        document
            .getElementById('sidebar')
            .classList.remove('show');

        document
            .getElementById('sidebarOverlay')
            .classList.remove('show');
    }

    document.querySelectorAll('.js-confirm-action').forEach((button) => {

        button.addEventListener('click', () => {

            const form = document.getElementById('adminConfirmForm');
            const methodInput = document.getElementById('adminConfirmMethod');
            const confirmButton = document.getElementById('adminConfirmButton');

            form.action = button.dataset.action;
            methodInput.value = button.dataset.method || 'POST';

            document.getElementById('adminConfirmTitle').textContent =
                button.dataset.title || 'Confirm Action';

            document.getElementById('adminConfirmMessage').textContent =
                button.dataset.message || 'Are you sure you want to continue?';

            confirmButton.textContent =
                button.dataset.confirmLabel || 'Continue';

            confirmButton.className =
                'btn rounded-3 ' + (button.dataset.confirmClass || 'btn-danger');

            new bootstrap.Modal(
                document.getElementById('adminConfirmModal')
            ).show();
        });
    });

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

</body>
</body>

</html>


