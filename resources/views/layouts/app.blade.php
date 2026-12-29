<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Sistem Informasi LPPM - AMIK Taruna</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo-amik-taruna.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

    @stack('styles')

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/neubrutalism.css') }}">
    <style>
        /* DESIGN AESTHETIC OVERRIDES */
        body:not(.dark-mode), body:not(.dark-mode) .main-wrapper, body:not(.dark-mode) .main-content, body:not(.dark-mode) .section {
            background-color: #f0ece4 !important; /* Warm earthy cream */
        }

        /* Navbar */
        body:not(.dark-mode) .navbar-bg {
            background-color: transparent !important;
            height: 70px;
        }
        body:not(.dark-mode) .main-navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05) !important;
        }
        body:not(.dark-mode) .main-navbar .nav-link {
            color: #333 !important;
        }

        /* Sidebar */
        body:not(.dark-mode) .main-sidebar {
            background: linear-gradient(180deg, #1a2f22 0%, #0f1f16 100%) !important;
            border-right: none;
        }
        body:not(.dark-mode) .main-sidebar .sidebar-menu li a {
            color: #e0e0e0 !important;
        }
        body:not(.dark-mode) .main-sidebar .sidebar-menu li.menu-header {
            color: #81c784 !important;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
        }
        body:not(.dark-mode) .main-sidebar .sidebar-menu li.active > a {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border-left: 3px solid #81c784 !important;
        }
        body:not(.dark-mode) .main-sidebar .sidebar-menu li a:hover {
            background-color: rgba(255, 255, 255, 0.07) !important;
        }
        /* Sidebar Bottom Button */
        body:not(.dark-mode) .main-sidebar .btn-primary {
            background-color: #2d4a3e !important;
            border-color: #2d4a3e !important;
            color: #ffffff !important;
            border-radius: 8px;
        }
        /* Sidebar logo light mode */
        body:not(.dark-mode) .sidebar-brand img {
            filter: drop-shadow(0 0 6px rgba(255,255,255,0.25));
        }

        /* Cards */
        body:not(.dark-mode) .card {
            background-color: #ffffff !important;
            border-radius: 10px !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07) !important;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        body:not(.dark-mode) .card .card-header {
            border-bottom: 1px solid rgba(0,0,0,0.05) !important;
        }
        body:not(.dark-mode) .card .card-header h4 {
            color: #333 !important;
            font-weight: 700;
        }
        body:not(.dark-mode) .card .card-header h4::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 16px;
            background-color: #4a90e2; /* blue accent */
            margin-right: 8px;
            border-radius: 2px;
            vertical-align: middle;
        }

        /* Stat Cards */
        body:not(.dark-mode) .card-statistic-1, body:not(.dark-mode) .card-statistic-2 {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            border: 1px solid rgba(0,0,0,0.05);
            background-color: #ffffff;
        }
        body:not(.dark-mode) .card-statistic-1 .card-header h4 {
            color: #666 !important;
        }
        body:not(.dark-mode) .card-statistic-1 .card-body {
            color: #1a2f22 !important;
            font-weight: bold;
            font-size: 24px;
        }
        body:not(.dark-mode) .card-statistic-1 .card-icon {
            border-radius: 8px;
        }

        /* Section Header */
        body:not(.dark-mode) .section-header {
            background-color: transparent !important;
            box-shadow: none !important;
            border-bottom: 2px solid #e2ded5;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        body:not(.dark-mode) .section-header h1 {
            color: #1a2f22 !important;
            font-weight: 800;
            font-size: 28px;
        }

        /* ================================================
           TABLES & DATATABLES
        ================================================ */
        .table-responsive {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin-bottom: 1rem;
        }
        .table-responsive > .table,
        .table-responsive > div > table,
        .table-responsive table.dataTable {
            min-width: 650px !important;
        }
        .table {
            border-collapse: collapse !important;
            border: 1.5px solid #d0cfc9 !important;
        }
        .table thead th {
            background-color: #1e3a28 !important;
            color: #ffffff !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            padding: 14px 16px !important;
            border: 1px solid #14281b !important;
            white-space: nowrap;
        }
        .table tbody tr {
            transition: background 0.15s;
        }
        .table tbody tr:hover {
            background-color: #f0ece4 !important;
        }
        .table td, .table th, table.dataTable td, table.dataTable th {
            vertical-align: middle !important;
            padding: 12px 14px !important;
            font-size: 13.5px !important;
            border: 1px solid #d0cfc9 !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
        }
        .table tbody tr:nth-of-type(odd)  { background-color: #faf9f7 !important; }
        .table tbody tr:nth-of-type(even) { background-color: #ffffff !important; }
        .table td .badge, .table td .btn { white-space: nowrap !important; }

        /* Modern Interactive Table Scroll Wrapper */
        .table-responsive,
        .table-scroll-wrapper {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            touch-action: pan-x !important;
            margin-top: 10px;
            margin-bottom: 10px;
            cursor: grab;
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        .table-scroll-wrapper.active-dragging,
        .table-responsive.active-dragging {
            cursor: grabbing !important;
        }

        /* Custom Visible Horizontal Scrollbar */
        .table-responsive::-webkit-scrollbar,
        .table-scroll-wrapper::-webkit-scrollbar,
        .dataTables_scrollBody::-webkit-scrollbar {
            height: 9px !important;
        }
        .table-responsive::-webkit-scrollbar-track,
        .table-scroll-wrapper::-webkit-scrollbar-track,
        .dataTables_scrollBody::-webkit-scrollbar-track {
            background: #e2ded5 !important;
            border-radius: 4px !important;
        }
        .table-responsive::-webkit-scrollbar-thumb,
        .table-scroll-wrapper::-webkit-scrollbar-thumb,
        .dataTables_scrollBody::-webkit-scrollbar-thumb {
            background: #1e3a28 !important;
            border-radius: 4px !important;
        }
        body.dark-mode .table-responsive::-webkit-scrollbar-track,
        body.dark-mode .table-scroll-wrapper::-webkit-scrollbar-track,
        body.dark-mode .dataTables_scrollBody::-webkit-scrollbar-track {
            background: #21262d !important;
        }
        body.dark-mode .table-responsive::-webkit-scrollbar-thumb,
        body.dark-mode .table-scroll-wrapper::-webkit-scrollbar-thumb,
        body.dark-mode .dataTables_scrollBody::-webkit-scrollbar-thumb {
            background: #3fb950 !important;
        }

        /* Table Minimum Width inside Scroll Wrapper */
        .table-responsive table,
        .table-scroll-wrapper table,
        .dataTables_wrapper table.dataTable {
            min-width: 1050px !important;
            margin-bottom: 0 !important;
        }

        /* Hide duplicated thead inside scroll body so no double header or dark line appears */
        .dataTables_scrollBody thead tr,
        .dataTables_scrollBody thead th,
        .dataTables_scrollBody thead td {
            height: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
            background: transparent !important;
            background-color: transparent !important;
            visibility: hidden !important;
        }
        .dataTables_scrollBody thead th * {
            display: none !important;
        }

        /* Stat Cards Layout & Text Wrapping Fix */
        .card.card-statistic-1,
        .card.card-statistic-2 {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            padding: 12px 14px !important;
            border-radius: 10px !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
            min-height: 76px !important;
        }
        .card.card-statistic-1 .card-icon,
        .card.card-statistic-2 .card-icon {
            width: 44px !important;
            height: 44px !important;
            line-height: 44px !important;
            font-size: 18px !important;
            border-radius: 8px !important;
            float: none !important;
            margin: 0 12px 0 0 !important;
            flex-shrink: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .card.card-statistic-1 .card-wrap,
        .card.card-statistic-2 .card-wrap {
            flex: 1 !important;
            min-width: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .card.card-statistic-1 .card-header,
        .card.card-statistic-2 .card-header {
            padding: 0 !important;
            margin: 0 0 2px 0 !important;
            background: transparent !important;
            border: none !important;
            height: auto !important;
            min-height: 0 !important;
        }
        .card.card-statistic-1 .card-header h4,
        .card.card-statistic-2 .card-header h4 {
            font-size: 12px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            line-height: 1.3 !important;
            margin: 0 !important;
            padding: 0 !important;
            white-space: normal !important;
            word-break: normal !important;
            overflow: visible !important;
            text-overflow: clip !important;
        }
        .card.card-statistic-1 .card-body,
        .card.card-statistic-2 .card-body {
            padding: 0 !important;
            font-size: 20px !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
            margin: 0 !important;
        }

        /* DataTables Controls — beautiful styling */
        .dataTables_wrapper {
            padding: 15px 5px !important;
            overflow: visible !important;
            overflow-x: visible !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .dataTables_scroll {
            width: 100% !important;
            margin-top: 12px;
            margin-bottom: 12px;
        }
        .dataTables_length label,
        .dataTables_filter label {
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
        }
        .dataTables_length select,
        .dataTables_filter input {
            border: 1.5px solid #d0cfc9 !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
            background-color: #fff !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06) !important;
            transition: border-color 0.2s, box-shadow 0.2s !important;
        }
        .dataTables_length select:focus,
        .dataTables_filter input:focus {
            border-color: #1e3a28 !important;
            box-shadow: 0 0 0 3px rgba(30,58,40,0.1) !important;
            outline: none !important;
        }
        .dataTables_info {
            font-size: 13px !important;
            color: #718096 !important;
            padding-top: 10px !important;
        }
        .dataTables_paginate {
            padding-top: 8px !important;
        }
        .dataTables_paginate .paginate_button {
            border: 1.5px solid #d0cfc9 !important;
            border-radius: 8px !important;
            padding: 5px 12px !important;
            margin: 2px 2px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            background: #fff !important;
            color: #4a5568 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06) !important;
            transition: all 0.15s !important;
        }
        .dataTables_paginate .paginate_button:hover {
            background: #f0ece4 !important;
            border-color: #1e3a28 !important;
            color: #1e3a28 !important;
        }
        .dataTables_paginate .paginate_button.current,
        .dataTables_paginate .paginate_button.current:hover {
            background: #1e3a28 !important;
            border-color: #1e3a28 !important;
            color: #fff !important;
            box-shadow: 0 2px 8px rgba(30,58,40,0.3) !important;
        }
        .dataTables_paginate .paginate_button.disabled,
        .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.4 !important;
            cursor: not-allowed !important;
        }

        /* ================================================
           CARD & SECTION ENHANCEMENTS
        ================================================ */
        body:not(.dark-mode) .card {
            background-color: #ffffff !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        body:not(.dark-mode) .card .card-header {
            background: #ffffff !important;
            border-bottom: 2px solid #f0ede8 !important;
            border-radius: 12px 12px 0 0 !important;
            padding: 18px 22px !important;
        }
        body:not(.dark-mode) .card .card-header h4 {
            color: #1a2f22 !important;
            font-weight: 700;
            font-size: 16px;
        }
        body:not(.dark-mode) .card .card-header h4::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 18px;
            background: linear-gradient(180deg, #1e3a28, #4a9e6a);
            margin-right: 10px;
            border-radius: 3px;
            vertical-align: middle;
        }

        /* ================================================
           BUTTONS
        ================================================ */
        body:not(.dark-mode) .btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
            letter-spacing: 0.2px;
            transition: all 0.18s ease !important;
        }
        body:not(.dark-mode) .btn-primary {
            background-color: #1e3a28 !important;
            border-color: #1e3a28 !important;
            color: #ffffff !important;
        }
        body:not(.dark-mode) .btn-primary:hover {
            background-color: #152a1e !important;
            box-shadow: 0 4px 12px rgba(30,58,40,0.3) !important;
        }

        /* ================================================
           INPUTS
        ================================================ */
        body:not(.dark-mode) .form-control {
            border-radius: 8px;
            border: 1.5px solid #d0cfc9;
            background-color: #ffffff;
            font-size: 14px;
            padding: 8px 14px;
        }
        body:not(.dark-mode) .form-control:focus {
            background-color: #ffffff;
            border-color: #1e3a28;
            box-shadow: 0 0 0 3px rgba(30, 58, 40, 0.12);
        }

        /* ================================================
           MOBILE RESPONSIVE ENHANCEMENTS
        ================================================ */
        @media (max-width: 767.98px) {
            .form-control, .custom-select, .btn { min-height: 40px; font-size: 14px; }
            .section-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 8px; padding-bottom: 12px; margin-bottom: 20px;
            }
            .section-header h1 { font-size: 22px !important; }
            .section-header-breadcrumb { margin-left: 0 !important; font-size: 12px; }
            .main-content { padding-left: 15px !important; padding-right: 15px !important; padding-top: 80px !important; }
            .card .card-header { padding: 12px 15px !important; flex-wrap: wrap; gap: 10px; }
            .card .card-body { padding: 15px !important; }
            .card-statistic-1, .card-statistic-2 { margin-bottom: 15px; }
            .dataTables_wrapper { padding: 10px 5px !important; }
            .dataTables_length, .dataTables_filter { text-align: center !important; float: none !important; margin-bottom: 10px !important; width: 100% !important; }
            .dataTables_filter input { width: 100% !important; margin-left: 0 !important; display: block; margin-top: 6px; }
            .dataTables_info { text-align: center !important; float: none !important; margin-bottom: 8px !important; }
            .dataTables_paginate { text-align: center !important; float: none !important; display: flex !important; flex-wrap: wrap !important; justify-content: center !important; gap: 3px !important; width: 100% !important; }
            .dataTables_wrapper .col-sm-12, .dataTables_wrapper .col-md-6, .dataTables_wrapper .col-md-5, .dataTables_wrapper .col-md-7 {
                padding-left: 0 !important; padding-right: 0 !important;
                width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important;
            }
        }
        @media (max-width: 575.98px) {
            .nav-link-user div { display: none !important; }
        }

        /* ================================================
           DARK MODE — Palet Slate Navy (GitHub Dark style)
           --dm-bg       : #0d1117   latar utama (hitam biru)
           --dm-surface  : #161b22   kartu/panel
           --dm-surface2 : #21262d   card header, input
           --dm-border   : #30363d   garis pembatas
           --dm-text     : #e6edf3   teks utama (cukup terang, tidak menyilaukan)
           --dm-muted    : #8b949e   teks sekunder
           --dm-green    : #3fb950   aksen hijau (sama tema LPPM)
           --dm-link     : #58a6ff   link / info
        ================================================ */
        body.dark-mode {
            background-color: #0d1117 !important;
            color: #e6edf3 !important;
        }
        body.dark-mode .main-wrapper,
        body.dark-mode .main-content,
        body.dark-mode .section {
            background-color: #0d1117 !important;
        }

        /* Navbar */
        body.dark-mode .main-navbar,
        body.dark-mode .navbar-bg {
            background-color: #161b22 !important;
            border-bottom: 1px solid #30363d !important;
            box-shadow: none !important;
        }
        body.dark-mode .main-navbar .nav-link,
        body.dark-mode .main-navbar .navbar-brand {
            color: #e6edf3 !important;
        }

        /* Sidebar */
        body.dark-mode .main-sidebar {
            background: #161b22 !important;
            border-right: 1px solid #30363d !important;
        }
        body.dark-mode .main-sidebar .sidebar-menu li a {
            color: #8b949e !important;
        }
        body.dark-mode .main-sidebar .sidebar-menu li a:hover {
            background-color: rgba(255,255,255,0.06) !important;
            color: #e6edf3 !important;
        }
        body.dark-mode .main-sidebar .sidebar-menu li.active > a {
            background-color: rgba(63,185,80,0.12) !important;
            color: #3fb950 !important;
            font-weight: 600;
            border-left: 3px solid #3fb950 !important;
        }
        body.dark-mode .main-sidebar .sidebar-menu li.menu-header {
            color: #3fb950 !important;
            opacity: 0.85;
        }
        /* Logo sidebar dark mode - tambahkan latar putih kecil agar logo terlihat jelas */
        body.dark-mode .sidebar-logo-wrap {
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            padding: 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        body.dark-mode .sidebar-logo-wrap img {
            filter: brightness(1) drop-shadow(0 1px 4px rgba(0,0,0,0.4));
        }
        body.dark-mode .sidebar-brand-text {
            color: #e6edf3 !important;
        }
        body.dark-mode .sidebar-brand,
        body.dark-mode .sidebar-brand a {
            background-color: #161b22 !important;
            color: #e6edf3 !important;
        }

        /* Cards */
        body.dark-mode .card,
        body.dark-mode .neu-card {
            background-color: #161b22 !important;
            border: 1px solid #30363d !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5) !important;
        }
        body.dark-mode .card .card-header {
            background-color: #21262d !important;
            border-bottom: 1px solid #30363d !important;
        }
        body.dark-mode .card .card-header h4 {
            color: #e6edf3 !important;
        }
        body.dark-mode .card .card-header h4::before {
            background: linear-gradient(180deg, #3fb950, #238636) !important;
        }
        body.dark-mode .card .card-body {
            color: #e6edf3 !important;
        }

        /* Typography */
        body.dark-mode h1, body.dark-mode h2, body.dark-mode h3,
        body.dark-mode h4, body.dark-mode h5, body.dark-mode h6 {
            color: #e6edf3 !important;
        }
        body.dark-mode p, body.dark-mode label,
        body.dark-mode span:not(.badge):not(.paginate_button),
        body.dark-mode .section-title, body.dark-mode .text-dark {
            color: #c9d1d9 !important;
        }
        body.dark-mode .text-muted { color: #8b949e !important; }

        /* Tables Dark Mode */
        body.dark-mode .table {
            border: 1.5px solid #30363d !important;
        }
        body.dark-mode .table thead th {
            background-color: #21262d !important;
            color: #e6edf3 !important;
            border: 1px solid #30363d !important;
        }
        body.dark-mode .table tbody tr:nth-of-type(odd) {
            background-color: #161b22 !important;
        }
        body.dark-mode .table tbody tr:nth-of-type(even) {
            background-color: #0d1117 !important;
        }
        body.dark-mode .table td, body.dark-mode .table th {
            color: #c9d1d9 !important;
            border: 1px solid #30363d !important;
        }
        body.dark-mode .table tbody tr:hover td {
            background-color: #1c2128 !important;
            color: #e6edf3 !important;
        }

        /* DataTables Controls */
        body.dark-mode .dataTables_length label,
        body.dark-mode .dataTables_filter label {
            color: #8b949e !important;
        }
        body.dark-mode .dataTables_info {
            color: #8b949e !important;
        }
        body.dark-mode .dataTables_length select,
        body.dark-mode .dataTables_filter input {
            background-color: #21262d !important;
            border: 1px solid #30363d !important;
            color: #e6edf3 !important;
            box-shadow: none !important;
        }
        body.dark-mode .dataTables_length select:focus,
        body.dark-mode .dataTables_filter input:focus {
            border-color: #3fb950 !important;
            box-shadow: 0 0 0 3px rgba(63,185,80,0.15) !important;
        }
        body.dark-mode .dataTables_paginate .paginate_button {
            background: #21262d !important;
            border: 1px solid #30363d !important;
            color: #8b949e !important;
            box-shadow: none !important;
        }
        body.dark-mode .dataTables_paginate .paginate_button:hover {
            background: #1c2128 !important;
            border-color: #3fb950 !important;
            color: #3fb950 !important;
        }
        body.dark-mode .dataTables_paginate .paginate_button.current,
        body.dark-mode .dataTables_paginate .paginate_button.current:hover {
            background: #238636 !important;
            border-color: #2ea043 !important;
            color: #ffffff !important;
        }
        body.dark-mode .dataTables_paginate .paginate_button.disabled {
            color: #484f58 !important;
        }

        /* Inputs & Forms */
        body.dark-mode .form-control,
        body.dark-mode .custom-select {
            background-color: #21262d !important;
            color: #e6edf3 !important;
            border: 1px solid #30363d !important;
        }
        body.dark-mode .form-control:focus,
        body.dark-mode .custom-select:focus {
            border-color: #3fb950 !important;
            box-shadow: 0 0 0 3px rgba(63,185,80,0.15) !important;
        }
        body.dark-mode .form-control::placeholder { color: #484f58 !important; }

        /* Modal */
        body.dark-mode .modal-content {
            background-color: #161b22 !important;
            border: 1px solid #30363d !important;
        }
        body.dark-mode .modal-header {
            background-color: #21262d !important;
            border-bottom: 1px solid #30363d !important;
            color: #e6edf3 !important;
        }
        body.dark-mode .modal-body {
            background-color: #161b22 !important;
            color: #c9d1d9 !important;
        }
        body.dark-mode .modal-footer {
            background-color: #21262d !important;
            border-top: 1px solid #30363d !important;
        }
        body.dark-mode .modal-title { color: #e6edf3 !important; }
        body.dark-mode .close { color: #8b949e !important; }

        /* Backgrounds */
        body.dark-mode .bg-white,
        body.dark-mode .bg-light,
        body.dark-mode .bg-whitesmoke {
            background-color: #161b22 !important;
        }

        /* Breadcrumb */
        body.dark-mode .breadcrumb {
            background-color: transparent !important;
        }
        body.dark-mode .breadcrumb-item a { color: #58a6ff !important; }
        body.dark-mode .breadcrumb-item.active { color: #8b949e !important; }
        body.dark-mode .breadcrumb-item + .breadcrumb-item::before { color: #484f58 !important; }

        /* Dropdown */
        body.dark-mode .dropdown-menu {
            background-color: #161b22 !important;
            border: 1px solid #30363d !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5) !important;
        }
        body.dark-mode .dropdown-item {
            color: #c9d1d9 !important;
        }
        body.dark-mode .dropdown-item:hover {
            background-color: #21262d !important;
            color: #e6edf3 !important;
        }
        body.dark-mode .dropdown-divider { border-color: #30363d !important; }
        body.dark-mode .dropdown-title { color: #8b949e !important; }

        /* Buttons */
        body.dark-mode .btn-primary {
            background-color: #238636 !important;
            border-color: #2ea043 !important;
        }
        body.dark-mode .btn-primary:hover {
            background-color: #2ea043 !important;
        }
        body.dark-mode .btn-secondary {
            background-color: #21262d !important;
            border-color: #30363d !important;
            color: #c9d1d9 !important;
        }
        body.dark-mode .btn-outline-primary {
            border-color: #3fb950 !important;
            color: #3fb950 !important;
        }
        body.dark-mode .btn-outline-primary:hover {
            background-color: #238636 !important;
            color: #ffffff !important;
        }

        /* List Group */
        body.dark-mode .list-group-item {
            background-color: #161b22 !important;
            border-color: #30363d !important;
            color: #c9d1d9 !important;
        }
        body.dark-mode .list-group-item:hover {
            background-color: #21262d !important;
        }

        /* Alert */
        body.dark-mode .alert {
            border-color: #30363d !important;
            color: #c9d1d9 !important;
        }
        body.dark-mode .alert-success {
            background-color: rgba(63,185,80,0.1) !important;
            border-color: #238636 !important;
            color: #3fb950 !important;
        }
        body.dark-mode .alert-warning {
            background-color: rgba(210,153,34,0.1) !important;
            border-color: #9e6a03 !important;
            color: #d29922 !important;
        }
        body.dark-mode .alert-danger {
            background-color: rgba(248,81,73,0.1) !important;
            border-color: #da3633 !important;
            color: #f85149 !important;
        }
        body.dark-mode .alert-info {
            background-color: rgba(88,166,255,0.1) !important;
            border-color: #1f6feb !important;
            color: #58a6ff !important;
        }

        /* Badges */
        body.dark-mode .badge-success { background-color: #238636 !important; color: #aff5b4 !important; }
        body.dark-mode .badge-warning { background-color: #9e6a03 !important; color: #f8e3a1 !important; }
        body.dark-mode .badge-danger  { background-color: #da3633 !important; color: #ffdcd7 !important; }
        body.dark-mode .badge-info    { background-color: #1f6feb !important; color: #cae8ff !important; }
        body.dark-mode .badge-primary { background-color: #1f6feb !important; color: #cae8ff !important; }
        body.dark-mode .badge-secondary { background-color: #21262d !important; color: #8b949e !important; border: 1px solid #30363d !important; }

        /* Section Header — dark mode override (harus lebih spesifik dari Stisla CSS) */
        body.dark-mode .section-header {
            background-color: transparent !important;
            box-shadow: none !important;
            border-bottom: 1px solid #21262d !important;
        }
        body.dark-mode .section-header h1,
        body.dark-mode section.section .section-header h1,
        body.dark-mode .section .section-header h1 {
            color: #e6edf3 !important;
            font-weight: 800 !important;
        }
        body.dark-mode .section-header-breadcrumb,
        body.dark-mode .section-header-breadcrumb .breadcrumb-item,
        body.dark-mode .section-header-breadcrumb .breadcrumb-item a {
            color: #8b949e !important;
        }
        body.dark-mode .section-header-breadcrumb .breadcrumb-item.active {
            color: #58a6ff !important;
        }
        /* Navbar-bg area di atas content (section title bar) */
        body.dark-mode .navbar-bg {
            background-color: #161b22 !important;
        }
        /* Pastikan semua teks di section tidak abu-abu tak terbaca */
        body.dark-mode .section-title {
            color: #e6edf3 !important;
        }
        body.dark-mode .section-body .card-title,
        body.dark-mode .section-body .card-header h4,
        body.dark-mode .section-body h1,
        body.dark-mode .section-body h2,
        body.dark-mode .section-body h3,
        body.dark-mode .section-body h4 {
            color: #e6edf3 !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/modern-elegant.css') }}?v={{ filemtime(public_path('assets/css/modern-elegant.css')) }}">
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i
                                    class="fas fa-bars"></i></a></li>
                    </ul>
                </form>
                <ul class="navbar-nav navbar-right">
                    <li class="dropdown"><a href="#" data-toggle="dropdown"
                            class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            @if(Auth::user()->foto_profil ?? false)<img src="{{ asset('uploads/' . Auth::user()->foto_profil) }}" alt="Foto profil" style="width:32px;height:32px;border-radius:50%;object-fit:cover;margin-right:10px;">@else<span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:50%;background:#1a9c5b;color:#fff;font-weight:700;font-size:12px;margin-right:10px;">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>@endif
                            <div class="d-sm-none d-lg-inline-block">Halo, {{ Auth::user()->name }}</div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-title">Role: {{ strtoupper(Auth::user()->role) }}</div>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item has-icon">
                                <i class="far fa-user"></i> Profile
                            </a>
                            <a href="#" id="darkModeToggle" class="dropdown-item has-icon">
                                <i class="fas fa-moon"></i> Mode Gelap
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="dropdown-item has-icon text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand">
                        <a href="{{ url('/dashboard') }}" style="display:flex; align-items:center; gap:10px;">
                            <span class="sidebar-logo-wrap">
                                <img src="{{ asset('img/logo-amik-taruna.png') }}" width="48" height="48" alt="Logo AMIK Taruna" style="border-radius:12px; object-fit:contain; background:#fff; padding:4px;">
                            </span>
                            <span class="sidebar-brand-text" style="font-size:14px; font-weight:700; letter-spacing:0.5px; line-height:1.2;">LPPM<br><small style="font-weight:400; font-size:11px; opacity:0.75;">AMIK Taruna</small></span>
                        </a>
                    </div>
                    <div class="sidebar-brand sidebar-brand-sm">
                        <a href="{{ url('/dashboard') }}">
                            <img src="{{ asset('img/logo-amik-taruna.png') }}" width="38" height="38" alt="Logo AMIK Taruna" style="border-radius:10px; object-fit:contain; background:#fff; padding:3px;">
                        </a>
                    </div>
                    <ul class="sidebar-menu">
                        <li class="menu-header">Dashboard</li>
                        <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/dashboard') }}"><i class="fas fa-fire"></i>
                                <span>Dashboard</span></a>
                        </li>

                        {{-- ROLE: LPPM --}}
                        @if (Auth::user()->role == 'lppm')
                            <li class="menu-header">Verifikasi & Monitoring</li>
                            <li class="{{ Request::routeIs('lppm.index') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('lppm.index') }}">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Validasi Proposal</span>
                                </a>
                            </li>
                            <li class="{{ Request::routeIs('lppm.monitoring.*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('lppm.monitoring.index') }}">
                                    <i class="fas fa-desktop"></i> <span>Monitoring Riwayat</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('lppm/verifikasi-laporan*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('lppm.laporan.index') }}">
                                    <i class="fas fa-check-double"></i> <span>Verifikasi Laporan</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('lppm/kakak-tangguh*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('kakak-tangguh.index') }}">
                                    <i class="fas fa-file-excel"></i> <span>Ekspor Kakak Tangguh</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('lppm/anggaran-rincian*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('lppm.anggaran.index') }}">
                                    <i class="fas fa-chart-pie"></i> <span>Anggaran LPPM</span>
                                </a>
                            </li>
                        @endif

                        {{-- ROLE: DOSEN --}}
                        @if (Auth::user()->role == 'dosen')
                            <li class="menu-header">Penelitian & Pengabdian</li>
                            <li class="{{ Request::is('proposal/baru') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('proposal.create') }}"><i
                                        class="fas fa-file-export"></i> <span>Pengajuan Baru</span></a>
                            </li>
                            <li class="{{ Request::is('proposal/riwayat') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('proposal.index') }}"><i class="fas fa-history"></i>
                                    <span>Riwayat Proposal</span></a>
                            </li>
                            <li class="menu-header">Pelaksanaan</li>
                            <li class="{{ Request::is('pelaksanaan*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('dosen.pelaksanaan.index') }}">
                                    <i class="fas fa-list-alt"></i> <span>Catatan Kegiatan</span>
                                </a>
                            </li>
                            <li class="menu-header">Pelaporan</li>
                            <li class="{{ Request::is('laporan-akhir*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('dosen.laporan.index') }}">
                                    <i class="fas fa-file-upload"></i> <span>Laporan Akhir</span>
                                </a>
                            </li>
                        @endif

                        {{-- ROLE: MAHASISWA --}}
                        @if (Auth::user()->role == 'mahasiswa')
                            <li class="menu-header">Penelitian & Pengabdian</li>
                            <li class="{{ Request::is('proposal/baru') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('proposal.create') }}"><i
                                        class="fas fa-file-export"></i> <span>Pengajuan Baru</span></a>
                            </li>
                            <li class="{{ Request::is('proposal/riwayat') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('proposal.index') }}"><i class="fas fa-history"></i>
                                    <span>Riwayat Proposal</span></a>
                            </li>
                            <li class="menu-header">Pelaksanaan</li>
                            <li class="{{ Request::is('pelaksanaan*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('dosen.pelaksanaan.index') }}">
                                    <i class="fas fa-list-alt"></i> <span>Catatan Kegiatan</span>
                                </a>
                            </li>
                            <li class="menu-header">Pelaporan</li>
                            <li class="{{ Request::is('laporan-akhir*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('dosen.laporan.index') }}">
                                    <i class="fas fa-file-upload"></i> <span>Laporan Akhir</span>
                                </a>
                            </li>
                        @endif

                        {{-- ROLE: WADIR II (Verifikasi Ketersediaan Anggaran) --}}
                        @if (Auth::user()->role == 'wadir_ii')
                            <li class="menu-header">Anggaran (Wadir II)</li>
                            <li class="{{ Request::is('wadir-ii/pencairan*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('wadir_ii.index') }}">
                                    <i class="fas fa-wallet"></i> <span>Verifikasi Anggaran</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('wadir-ii/riwayat*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('wadir_ii.riwayat') }}">
                                    <i class="fas fa-history"></i> <span>Riwayat Pendanaan</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('wadir-ii/anggaran-lppm*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('wadir_ii.anggaran.index') }}">
                                    <i class="fas fa-money-bill-wave"></i> <span>Anggaran LPPM</span>
                                </a>
                            </li>
                            @if (Auth::user()->role == 'lppm')
                            <li class="{{ Request::is('settings*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('settings.index') }}">
                                    <i class="fas fa-cog"></i>
                                    <span>Pengaturan Sistem</span>
                                </a>
                            </li>
                            @endif
                        @endif

                        {{-- ROLE: DIREKTUR (Pengesahan Pendanaan) --}}
                        @if (Auth::user()->role == 'direktur')
                            <li class="menu-header">Anggaran (Direktur)</li>
                            <li class="{{ Request::routeIs('direktur.pengesahan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('direktur.pengesahan') }}">
                                    <i class="fas fa-stamp"></i> <span>Pengesahan Pendanaan</span>
                                </a>
                            </li>
                            <li class="{{ Request::routeIs('direktur.riwayat_pengesahan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('direktur.riwayat_pengesahan') }}">
                                    <i class="fas fa-history"></i> <span>Riwayat Pengesahan</span>
                                </a>
                            </li>
                            {{-- <li class="{{ Request::routeIs('direktur.anggaran_lppm') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('direktur.anggaran_lppm') }}">
                                    <i class="fas fa-file-invoice-dollar"></i> <span>Pengesahan Anggaran LPPM</span>
                                </a>
                            </li> --}}
                        @endif

                        {{-- ROLE: ADMINISTRASI (Dan LPPM sebagai Master Admin) --}}
                        @if (Auth::user()->role == 'administrasi')
                            <li class="menu-header">Pelayanan Administrasi</li>
                            <li class="{{ Request::routeIs('admin.surat.index') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.surat.index') }}">
                                    <i class="fas fa-envelope-open-text"></i> <span>Antrean Surat Tugas</span>
                                </a>
                            </li>
                            <li class="{{ Request::routeIs('admin.surat.riwayat') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.surat.riwayat') }}">
                                    <i class="fas fa-history"></i> <span>Riwayat Surat Tugas</span>
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'administrasi' || Auth::user()->role == 'lppm')
                            <li class="menu-header">Sistem & User</li>
                            <li class="{{ Request::is('users*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('users.index') }}">
                                    <i class="fas fa-users-cog"></i>
                                    <span>Manajemen User</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('announcements*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('announcements.index') }}">
                                    <i class="fas fa-bullhorn"></i>
                                    <span>Kelola Berita</span>
                                </a>
                            </li>
                        @endif

                        {{-- ROLE: DIREKTUR & PPM & KAPRODI --}}
                        @if (Auth::user()->role == 'direktur' || Auth::user()->role == 'ppm' || Auth::user()->role == 'kaprodi')
                            <li class="menu-header">Monitoring Pimpinan</li>
                            <li class="{{ Request::is('arsip*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('arsip.index') }}">
                                    <i class="fas fa-archive"></i>
                                    <span>Arsip LPPM</span>
                                </a>
                            </li>
                        @endif

                    </ul>

                    <div class="mt-4 mb-4 p-3 hide-sidebar-mini">
                        <a href="#" class="btn btn-primary btn-lg btn-block btn-icon-split">
                            TA Amirzada Shafir
                        </a>
                    </div>
                </aside>
            </div>

            <div class="main-content">
                @yield('content')
            </div>

            <footer class="main-footer">
                <div class="footer-left">
                    Copyright &copy; 2026 <div class="bullet"></div> AMIK Taruna Probolinggo
                </div>
                <div class="footer-right">
                    v1.1
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/modules/popper.js') }}"></script>
    <script src="{{ asset('assets/modules/tooltip.js') }}"></script>
    <script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/modules/moment.min.js') }}"></script>
    <script src="{{ asset('assets/js/stisla.js') }}"></script>

    <!-- DataTables JS -->
    <script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}"></script>

    @stack('scripts')

    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="{{ asset('assets/js/neubrutalism.js') }}"></script>

    {{-- SweetAlert Session --}}
    <script>
        @if(session('success'))
            Swal.fire({
                toast: true, position: 'top-end', icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false, timer: 2500, timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                toast: true, position: 'top-end', icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false, timer: 4000, timerProgressBar: true
            });
        @endif

        // Prevent accidental scrolling on number inputs
        $('input[type=number]').on('wheel', function(e) {
            $(this).blur();
        });

        // Global DataTables Initialization & Interactive Mouse Drag-to-Scroll
        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('.table:not(.no-datatable)').each(function() {
                    if (!$.fn.DataTable.isDataTable(this)) {
                        var $table = $(this);
                        var $parent = $table.parent();

                        // Enclose table in table-scroll-wrapper if not already wrapped
                        if (!$parent.hasClass('table-scroll-wrapper') && !$parent.hasClass('table-responsive')) {
                            $table.wrap('<div class="table-scroll-wrapper"></div>');
                        }

                        $table.DataTable({
                            scrollX: false, // Single HTML table (100% native header alignment!)
                            autoWidth: false,
                            language: {
                                search: 'Cari:', lengthMenu: 'Tampil _MENU_ data', info: 'Menampilkan _START_–_END_ dari _TOTAL_ data', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                            }
                        });
                    }
                });

                // Interactive Mouse Drag-to-Scroll & Touch Swipe for all table scroll containers
                $('.table-responsive, .table-scroll-wrapper').each(function() {
                    var slider = this;
                    var isDown = false;
                    var startX;
                    var scrollLeft;

                    $(slider).off('mousedown mouseleave mouseup mousemove');

                    $(slider).on('mousedown', function(e) {
                        // Don't trigger drag when clicking interactive elements
                        if ($(e.target).closest('a, button, input, select, .btn, .dropdown-menu, label').length) return;
                        isDown = true;
                        $(slider).addClass('active-dragging');
                        startX = e.pageX - slider.offsetLeft;
                        scrollLeft = slider.scrollLeft;
                    });

                    $(slider).on('mouseleave mouseup', function() {
                        isDown = false;
                        $(slider).removeClass('active-dragging');
                    });

                    $(slider).on('mousemove', function(e) {
                        if (!isDown) return;
                        e.preventDefault();
                        var x = e.pageX - slider.offsetLeft;
                        var walk = (x - startX) * 1.5; // Drag speed multiplier
                        slider.scrollLeft = scrollLeft - walk;
                    });
                });
            }
        });

        // Dark Mode Logic
        const toggleBtn = document.getElementById('darkModeToggle');
        if(toggleBtn) {
            const icon = toggleBtn.querySelector('i');
            const body = document.body;

            // Cek local storage
            if (localStorage.getItem('theme') === 'dark') {
                body.classList.add('dark-mode');
                icon.classList.replace('fa-moon', 'fa-sun');
                toggleBtn.innerHTML = '<i class="fas fa-sun"></i> Mode Terang';
            }

            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                body.classList.toggle('dark-mode');
                if (body.classList.contains('dark-mode')) {
                    localStorage.setItem('theme', 'dark');
                    icon.classList.replace('fa-moon', 'fa-sun');
                    toggleBtn.innerHTML = '<i class="fas fa-sun"></i> Mode Terang';
                } else {
                    localStorage.setItem('theme', 'light');
                    icon.classList.replace('fa-sun', 'fa-moon');
                    toggleBtn.innerHTML = '<i class="fas fa-moon"></i> Mode Gelap';
                }
            });
        }
    </script>
    <script>
        // Sidebar selalu terbuka saat halaman dimuat (tidak mengingat mode mini)
        const paksaSidebarTerbuka = () => { document.body.classList.remove('sidebar-mini'); if (window.innerWidth > 1024) document.body.classList.remove('sidebar-gone'); };
        paksaSidebarTerbuka();
        window.addEventListener('load', paksaSidebarTerbuka);
        setTimeout(paksaSidebarTerbuka, 300);
        document.querySelectorAll('[data-toggle="sidebar"]').forEach(el => el.addEventListener('click', () => {
            if (window.innerWidth <= 1024) setTimeout(() => document.body.classList.toggle('sidebar-show'), 50);
        }));
        try { Object.keys(localStorage).filter(k => k.toLowerCase().includes('sidebar')).forEach(k => localStorage.removeItem(k)); } catch(e) {}
    </script>
</body>

</html>

