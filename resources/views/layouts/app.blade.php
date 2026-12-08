<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Laptop HelpDesk') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">


    <style>
        :root {
            --navy: #14243a;
            --blue: #2563eb;
            --bg: #f4f7fb;
            --muted: #8290a3;
        }

        body {
            background: var(--bg);
            font-family: Inter, system-ui, -apple-system, Segoe UI, sans-serif;
            color: #243247;
        }

        .sidebar {
            width: 255px;
            min-height: 100vh;
            background: var(--navy);
            position: fixed;
            left: 0;
            top: 0;
            padding: 22px 15px;
            color: #fff;
            z-index: 1000;
        }

        .brand {
            font-weight: 800;
            font-size: 18px;
            padding: 8px 12px 25px;
            display: block;
            color: #fff;
            text-decoration: none;
        }

        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: #8090a6;
            padding: 18px 12px 7px;
        }

        .sidebar .nav-link {
            color: #b9c5d5;
            padding: 11px 13px;
            border-radius: 9px;
            margin: 3px 0;
            font-size: 14px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #263c59;
            color: #fff;
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 72px;
            background: #fff;
            border-bottom: 1px solid #e8edf4;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .content {
            padding: 28px 30px;
        }

        .card {
            border: 1px solid #e9eef5;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(24, 45, 75, .035);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
            background: #edf4ff;
            color: #2563eb;
        }

        .table thead th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #7c899b;
            background: #f8fafc;
            border-bottom: 0;
        }

        .table td {
            vertical-align: middle;
            font-size: 13px;
            padding: 14px 12px;
        }

        .page-title {
            font-weight: 750;
            letter-spacing: -.5px;
        }

        .form-control,
        .form-select {
            border-color: #dfe6ef;
            border-radius: 9px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12);
        }

        .btn {
            border-radius: 9px;
            font-weight: 600;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #dfe6ef;
            border-radius: 9px;
            padding: 6px 10px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 27px;
        }

        .laptop-pagination .pagination {
            margin-bottom: 0;
            gap: 4px;
            flex-wrap: wrap;
        }

        .laptop-pagination .page-link {
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 14px;
        }

        /* Summernote Editor */
        .note-editor.note-frame {
            border: 1px solid #dfe6ef;
            border-radius: 9px;
            overflow: hidden;
        }

        .note-editor .note-editing-area {
            background: #fff;
        }

        .note-editor.note-frame:focus-within {
            border-color: #2563eb;
        }

        .note-editor .note-toolbar {
            background: #f8fafc;
            border-bottom: 1px solid #e9eef5;
        }

        .note-editor .note-editing-area .note-editable {
            padding: 12px;
            color: #243247;
            font-size: 14px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 75px;
            }

            .sidebar .nav-link span,
            .brand span,
            .nav-label {
                display: none;
            }

            .sidebar .nav-link {
                text-align: center;
            }

            .main {
                margin-left: 75px;
            }

            .content {
                padding: 20px 14px;
            }

            .topbar {
                padding: 12px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <a class="brand" href="{{ route('dashboard') }}">
            <i class="bi bi-laptop me-2"></i>
            <span>AssetDesk</span>
        </a>

        <div class="nav-label">Workspace</div>

        @if (auth()->user()->hasAnyRole(['Admin', 'HelpDesk']))
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid me-2"></i>
                <span>Dashboard</span>
            </a>

            <a class="nav-link {{ request()->routeIs('laptops.*') ? 'active' : '' }}"
                href="{{ route('laptops.index') }}">
                <i class="bi bi-pc-display me-2"></i>
                <span>Laptop Inventory</span>
            </a>

            <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}"
                href="{{ route('tickets.index') }}">
                <i class="bi bi-ticket-perforated me-2"></i>
                <span>Tickets</span>
            </a>
        @endif

        @if (auth()->user()->hasRole('User'))
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid me-2"></i>
                <span>Dashboard</span>
            </a>

            <a class="nav-link {{ request()->routeIs('my-laptop') ? 'active' : '' }}" href="{{ route('my-laptop') }}">
                <i class="bi bi-laptop me-2"></i>
                <span>My Laptop</span>
            </a>

            <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}"
                href="{{ route('tickets.index') }}">
                <i class="bi bi-ticket-perforated me-2"></i>
                <span>My Tickets</span>
            </a>
        @endif

        @if (auth()->user()->hasRole('Admin'))
            <div class="nav-label">Administration</div>

            <a class="nav-link" href="{{ route('imports.laptops') }}">
                <i class="bi bi-file-earmark-arrow-up me-2"></i>
                <span>Excel Import</span>
            </a>

            <a class="nav-link" href="{{ route('reports.index') }}">
                <i class="bi bi-bar-chart me-2"></i>
                <span>Reports</span>
            </a>

            <a class="nav-link" href="{{ route('users.index') }}">
                <i class="bi bi-people me-2"></i>
                <span>User Management</span>
            </a>
        @endif

        <div class="mt-auto pt-4">

            <div class="nav-label">Account</div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    <span>Logout</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- Main Content -->
    <main class="main">

        <!-- Topbar -->
        <header class="topbar">

            <div>
                <span class="text-secondary small">Workspace /</span>
                <strong>@yield('title', 'Dashboard')</strong>
            </div>

            <div class="d-flex align-items-center gap-3">

                <span class="small text-secondary">
                    {{ auth()->user()->name }}
                </span>

                <span class="badge text-bg-light border">
                    {{ auth()->user()->getRoleNames()->first() }}
                </span>

                <div class="rounded-circle bg-primary text-white"
                    style="width:36px;height:36px;text-align:center;padding-top:8px">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <!-- Page Content -->
        <section class="content">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please check the following:</strong>

                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            @yield('content')

        </section>

    </main>

    <!-- jQuery - Load first -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <script>
        $(document).ready(function() {

            // Initialize all Select2 dropdowns with class select2
            $('.select2').each(function() {
                if (!$(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2({
                        placeholder: $(this).data('placeholder') || 'Select an option',
                        allowClear: true,
                        width: '100%',
                        minimumResultsForSearch: 0
                    });
                }
            });

            // Existing laptop and issue type dropdowns
            $('#laptop_id, #issue_type').each(function() {
                if (!$(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2({
                        placeholder: 'Select an option',
                        allowClear: true,
                        width: '100%',
                        minimumResultsForSearch: 0
                    });
                }
            });

            // Initialize Summernote
            if ($('#issue_details').length && !$('#issue_details').next('.note-editor').length) {
                $('#issue_details').summernote({
                    placeholder: 'Describe the laptop issue...',
                    height: 200,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['fullscreen']]
                    ]
                });
            }

        });
    </script>

    @stack('scripts')
