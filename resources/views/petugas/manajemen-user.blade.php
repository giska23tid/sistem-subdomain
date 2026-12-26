<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | Diskominfotik</title>

    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #123b65;
            --blue: #1769a6;
            --background: #f3f6fb;
            --text: #172b4d;
            --muted: #718096;
            --border: #e2eaf2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            background: var(--background);
            color: var(--text);
        }

        .main-content {
            margin-left: 270px;
            width: calc(100% - 270px);
            min-height: 100vh;
            padding: 34px 38px 45px;
            background: var(--background);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .header-text { max-width: 700px; }

        .page-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 9px;
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .page-header h1 {
            margin: 0 0 8px;
            color: var(--navy);
            font-size: 27px;
            font-weight: 750;
        }

        .page-header p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .header-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 15px;
            background: #e5f1fc;
            color: var(--blue);
            font-size: 25px;
        }

        /* INFORMASI */

        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-bottom: 20px;
            padding: 17px 19px;
            border: 1px solid #cfe5f8;
            border-radius: 12px;
            background: #eaf4fd;
            color: #52718e;
            font-size: 12px;
            line-height: 1.7;
        }

        .info-box > i {
            flex-shrink: 0;
            color: var(--blue);
            font-size: 20px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 3px;
            color: #174b78;
            font-size: 13px;
        }

        /* TAB */

        .user-tabs {
            display: flex;
            width: 100%;
            gap: 10px;
            margin-bottom: 20px;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #fff;
        }

        .user-tab {
            display: inline-flex;
            flex: 1;
            width: 50%;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 8px;
            color: #64748b;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
            transition: .2s;
        }

        .user-tab:hover {
            background: #f2f7fc;
            color: var(--blue);
        }

        .user-tab.active {
            background: var(--blue);
            color: #fff;
        }

        .tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 23px;
            height: 23px;
            padding: 0 6px;
            border-radius: 20px;
            background: #eaf2fc;
            color: var(--blue);
            font-size: 10px;
        }

        .user-tab.active .tab-count {
            background: rgba(255,255,255,.2);
            color: #fff;
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(18, 59, 101, .035);
        }

        .summary-icon {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: #eaf2fc;
            color: #2872ad;
            font-size: 21px;
        }

        .summary-icon.green {
            background: #e5f6ed;
            color: #218653;
        }

        .summary-card p {
            margin: 0 0 7px;
            color: var(--muted);
            font-size: 12px;
        }

        .summary-card h3 {
            margin: 0;
            color: var(--navy);
            font-size: 25px;
            font-weight: 750;
        }

        /* CONTENT */

        .content-card {
            margin-bottom: 22px;
            padding: 21px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(18, 59, 101, .035);
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 19px;
        }

        .section-heading h2 {
            margin: 0 0 6px;
            color: var(--navy);
            font-size: 16px;
            font-weight: 700;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        /* BUTTON */

        .primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 15px;
            border: none;
            border-radius: 9px;
            background: var(--blue);
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
            white-space: nowrap;
        }

        .primary-button:hover { background: #12588e; }

        .search-button {
            height: 42px;
            padding: 0 17px;
            border: none;
            border-radius: 9px;
            background: var(--blue);
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 15px;
            border: 1px solid #dfe7ef;
            border-radius: 9px;
            color: #64748b;
            background: #fff;
            font-size: 12px;
            text-decoration: none;
        }

        /* SEARCH */

        .filter-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 19px;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 150px;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #8c9bad;
        }

        .search-box input {
            width: 100%;
            height: 42px;
            padding: 0 13px 0 39px;
            border: 1px solid #dfe7ef;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #46566b;
            font-family: inherit;
            font-size: 12px;
        }

        .search-box input:focus,
        .form-control:focus {
            border-color: #8bbce0;
            box-shadow: 0 0 0 3px rgba(23, 105, 166, .08);
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #edf1f6;
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        th {
            padding: 15px 13px;
            background: #f7f9fc;
            color: #718096;
            font-size: 10px;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-top: 1px solid #edf1f6;
            color: #526278;
            font-size: 12px;
            line-height: 1.6;
            vertical-align: middle;
        }

        tbody tr:hover { background: #fbfdff; }

        .user-name {
            margin-bottom: 4px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 650;
        }

        .user-email {
            color: var(--muted);
            font-size: 11px;
        }

        .user-role {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #eaf4fd;
            color: var(--blue);
            font-size: 10px;
            font-weight: 650;
            white-space: nowrap;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px 10px;
            border: 1px solid #cfe5f8;
            border-radius: 8px;
            background: #edf6fd;
            color: var(--blue);
            font-family: inherit;
            font-size: 11px;
            font-weight: 650;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .action-button:hover { background: #dceefa; }

        .action-button.delete {
            border-color: #f5cccc;
            background: #fff0f0;
            color: #b52c2c;
        }

        .action-button.delete:hover { background: #fde2e2; }

        .action-button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        /* EMPTY */

        .empty-state {
            padding: 38px 20px;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: #a8b8ca;
            font-size: 35px;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 6px;
            color: var(--navy);
            font-size: 13px;
        }

        /* ALERT */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert.success {
            border: 1px solid #b9e8ca;
            background: #e9f8ef;
            color: #197544;
        }

        .alert.error,
        .alert.validation {
            border: 1px solid #f2c6c6;
            background: #fff0f0;
            color: #b52c2c;
        }

        .alert.validation { display: block; }

        .alert ul {
            margin: 5px 0 0;
            padding-left: 20px;
        }

        /* DETAIL */

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .detail-item {
            padding: 13px;
            border: 1px solid #edf1f6;
            border-radius: 9px;
            background: #f9fbfd;
        }

        .detail-item span {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 10px;
        }

        .detail-item strong {
            display: block;
            color: var(--navy);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        /* PAGINATION */

        .pagination-wrapper {
            margin-top: 20px;
            overflow-x: auto;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination-wrapper nav > div {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            min-height: 34px;
            padding: 6px 10px;
            border: 1px solid #e2eaf2;
            border-radius: 7px;
            color: #53677e;
            font-size: 11px;
            text-decoration: none;
        }

        .pagination-wrapper a:hover {
            background: #edf6fd;
            color: var(--blue);
        }

        .pagination-wrapper span[aria-current="page"] span {
            border-color: var(--blue);
            background: var(--blue);
            color: #fff;
        }

        /* MODAL */

        .modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 35, 58, .55);
        }

        .modal.show { display: flex; }

        .modal-content {
            width: 100%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 24px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .18);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            margin: 0 0 6px;
            color: var(--navy);
            font-size: 18px;
        }

        .modal-header p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .close-button {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border: none;
            border-radius: 8px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 17px;
            cursor: pointer;
        }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #40536a;
            font-size: 12px;
            font-weight: 650;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #dfe7ef;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #46566b;
            font-family: inherit;
            font-size: 12px;
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 22px;
        }

        .secondary-button {
            min-height: 40px;
            padding: 0 15px;
            border: 1px solid #dfe7ef;
            border-radius: 9px;
            background: #fff;
            color: #64748b;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
        }

        .footer {
            padding: 12px 0 5px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (min-width: 761px) and (max-width: 1000px) {
            .main-content {
                margin-left: 220px;
                width: calc(100% - 220px);
                padding: 27px 22px 35px;
            }
        }

        @media (max-width: 760px) {
            .main-content {
                width: 100%;
                margin-left: 0;
                padding: 22px 17px 30px;
            }

            .content-card { padding: 17px; }
            .filter-row { flex-wrap: wrap; }
            .search-box { flex-basis: 100%; }
            .user-tabs { flex-wrap: wrap; }
        }

        @media (max-width: 560px) {
            .main-content { padding: 18px 12px 25px; }
            .page-header h1 { font-size: 23px; }
            .page-header p { font-size: 12px; }

            .header-icon {
                width: 45px;
                height: 45px;
                font-size: 21px;
            }

            .summary-grid { gap: 9px; }

            .summary-card {
                align-items: flex-start;
                gap: 10px;
                padding: 14px 12px;
            }

            .summary-icon {
                width: 37px;
                height: 37px;
                font-size: 17px;
            }

            .summary-card p { font-size: 10px; }
            .summary-card h3 { font-size: 21px; }
            .content-card { padding: 14px; }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-heading h2 { font-size: 14px; }
            .primary-button { width: 100%; }
            .info-box { padding: 14px; }
            .modal-content { padding: 19px; }
            .detail-grid { grid-template-columns: 1fr; }
            .user-tab { flex: 1; padding: 11px 10px; }
        }

        @media (max-width: 360px) {
            .summary-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['role' => 'petugas'])

<main class="main-content">
    <section class="page-wrapper">

        {{-- HEADER --}}
        <header class="page-header">
            <div class="header-text">
                <div class="page-eyebrow">
                    <i class="bi bi-people-fill"></i>
                    AREA PENGELOLAAN DISKOMINFOTIK
                </div>

                <h1>Manajemen User</h1>

                <p>
                    Kelola akun pengguna OPD dan Petugas Diskominfotik
                    yang terdaftar pada sistem.
                </p>
            </div>

            <div class="header-icon">
                <i class="bi bi-people-fill"></i>
            </div>
        </header>

        {{-- INFORMASI --}}
        <div class="info-box">
            <i class="bi bi-info-circle"></i>
            <div>
                <strong>Informasi Manajemen User</strong>

                @if ($tab === 'opd')
                    Halaman ini digunakan untuk melihat dan mengelola akun
                    Perangkat Daerah yang telah terdaftar pada sistem.
                @else
                    Halaman ini digunakan untuk mengelola akun Petugas
                    Diskominfotik yang memiliki akses ke sistem.
                @endif
            </div>
        </div>

        {{-- PESAN BERHASIL --}}
        @if (session('success'))
            <div class="alert success">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- PESAN GAGAL --}}
        @if (session('error'))
            <div class="alert error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- VALIDASI --}}
        @if ($errors->any())
            <div class="alert validation">
                <strong>
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Terdapat kesalahan pada pengisian formulir:
                </strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TAB AKUN --}}
        <div class="user-tabs">
            <a
                href="{{ route('petugas.users', ['tab' => 'opd']) }}"
                class="user-tab {{ $tab === 'opd' ? 'active' : '' }}"
            >
                <i class="bi bi-building"></i>
                Akun OPD
                <span class="tab-count">{{ $totalOpd }}</span>
            </a>

            <a
                href="{{ route('petugas.users', ['tab' => 'petugas']) }}"
                class="user-tab {{ $tab === 'petugas' ? 'active' : '' }}"
            >
                <i class="bi bi-people-fill"></i>
                Akun Petugas
                <span class="tab-count">{{ $totalPetugas }}</span>
            </a>
        </div>

        {{-- RINGKASAN --}}
        <section class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="bi {{ $tab === 'opd' ? 'bi-building' : 'bi-people' }}"></i>
                </div>

                <div>
                    <p>{{ $tab === 'opd' ? 'Total Akun OPD' : 'Total Akun Petugas' }}</p>
                    <h3>{{ $totalCount }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon green">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <p>Jenis Pengguna</p>
                    <h3>{{ $tab === 'opd' ? 'OPD' : 'Petugas' }}</h3>
                </div>
            </div>
        </section>

        {{-- DAFTAR USER --}}
        <section class="content-card">

            <div class="section-heading">
                <div>
                    <h2>{{ $tab === 'opd' ? 'Daftar Akun OPD' : 'Daftar Akun Petugas' }}</h2>

                    <p>
                        @if ($tab === 'opd')
                            Lihat dan kelola informasi akun Perangkat Daerah
                            yang telah terdaftar pada sistem.
                        @else
                            Kelola informasi akun Petugas yang terdaftar
                            pada sistem.
                        @endif
                    </p>
                </div>

                @if ($tab === 'petugas')
                    <button
                        type="button"
                        class="primary-button"
                        onclick="openModal('addModal')"
                    >
                        <i class="bi bi-person-plus-fill"></i>
                        Tambah Petugas
                    </button>
                @endif
            </div>

            {{-- PENCARIAN --}}
            <form
                action="{{ route('petugas.users') }}"
                method="GET"
                class="filter-row"
            >
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div class="search-box">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ $tab === 'opd'
                            ? 'Cari nama OPD, nama pengguna, NIP, atau email...'
                            : 'Cari nama, NIP, atau email Petugas...' }}"
                        aria-label="Cari akun pengguna"
                    >
                </div>

                <button type="submit" class="search-button">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a
                    href="{{ route('petugas.users', ['tab' => $tab]) }}"
                    class="reset-button"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            </form>

            {{-- TABEL AKUN OPD --}}
            @if ($tab === 'opd')
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA OPD</th>
                                <th>NAMA PENGGUNA</th>
                                <th>NIP</th>
                                <th>EMAIL</th>
                                <th>TANGGAL TERDAFTAR</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>

                                    <td>
                                        <div class="user-name">
                                            {{ $user->opd->nama_opd ?? '-' }}
                                        </div>

                                        <span class="user-role">
                                            <i class="bi bi-building"></i>
                                            OPD
                                        </span>
                                    </td>

                                    <td>
                                        <div class="user-name">
                                            {{ $user->name }}
                                        </div>
                                    </td>

                                    <td>{{ $user->nip ?? '-' }}</td>

                                    <td>
                                        <div class="user-email">
                                            {{ $user->email }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $user->created_at
                                            ? $user->created_at->translatedFormat('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            {{-- DETAIL OPD --}}
                                            <button
                                                type="button"
                                                class="action-button"
                                                onclick="openDetailModal(@js([
                                                    'opd' => $user->opd->nama_opd ?? '-',
                                                    'name' => $user->name,
                                                    'nip' => $user->nip ?? '-',
                                                    'email' => $user->email,
                                                    'date' => $user->created_at
                                                        ? $user->created_at->translatedFormat('d M Y')
                                                        : '-'
                                                ]))"
                                                title="Lihat detail akun"
                                            >
                                                <i class="bi bi-eye-fill"></i>
                                                Detail
                                            </button>

                                            {{-- EDIT OPD --}}
                                            <button
                                                type="button"
                                                class="action-button"
                                                onclick="openOpdEditModal(
                                                    '{{ route('petugas.users.opd.update', $user->id) }}',
                                                    @js([
                                                        'name' => $user->name,
                                                        'nip' => $user->nip,
                                                        'email' => $user->email
                                                    ])
                                                )"
                                                title="Edit akun OPD"
                                            >
                                                <i class="bi bi-pencil-fill"></i>
                                                Edit
                                            </button>

                                            {{-- UBAH PASSWORD OPD --}}
                                            <button
                                                type="button"
                                                class="action-button"
                                                onclick="openOpdPasswordModal(
                                                    '{{ route('petugas.users.opd.password', $user->id) }}',
                                                    @js($user->name)
                                                )"
                                                title="Ubah password OPD"
                                            >
                                                <i class="bi bi-key-fill"></i>
                                                Password
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="bi bi-building"></i>

                                            <strong>Belum ada akun OPD</strong>

                                            <p>
                                                Belum terdapat akun OPD
                                                yang sesuai dengan pencarian.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            {{-- TABEL AKUN PETUGAS --}}
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA PETUGAS</th>
                                <th>NIP</th>
                                <th>EMAIL</th>
                                <th>TANGGAL DIBUAT</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>

                                    <td>
                                        <div class="user-name">
                                            {{ $user->name }}
                                        </div>

                                        <span class="user-role">
                                            <i class="bi bi-shield-check"></i>
                                            Petugas
                                        </span>
                                    </td>

                                    <td>{{ $user->nip ?? '-' }}</td>

                                    <td>
                                        <div class="user-email">
                                            {{ $user->email }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $user->created_at
                                            ? $user->created_at->translatedFormat('d M Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            {{-- UBAH PASSWORD PETUGAS --}}
                                            <button
                                                type="button"
                                                class="action-button"
                                                onclick="openPasswordModal(
                                                    '{{ route('petugas.users.password', $user->id) }}',
                                                    @js($user->name)
                                                )"
                                                title="Ubah password"
                                            >
                                                <i class="bi bi-key-fill"></i>
                                                Password
                                            </button>

                                            {{-- HAPUS PETUGAS --}}
                                            @if ($user->id !== auth()->id())
                                                <form
                                                    action="{{ route('petugas.users.destroy', $user->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus akun Petugas ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="action-button delete"
                                                        title="Hapus akun"
                                                    >
                                                        <i class="bi bi-trash-fill"></i>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <button
                                                    type="button"
                                                    class="action-button delete"
                                                    disabled
                                                    title="Akun yang sedang digunakan tidak dapat dihapus"
                                                >
                                                    <i class="bi bi-lock-fill"></i>
                                                    Hapus
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="bi bi-people"></i>

                                            <strong>Belum ada akun Petugas</strong>

                                            <p>
                                                Belum terdapat akun Petugas
                                                yang sesuai dengan pencarian.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- PAGINATION --}}
            @if ($users->hasPages())
                <div class="pagination-wrapper">
                    {{ $users->links() }}
                </div>
            @endif

        </section>

        {{-- FOOTER --}}
        <footer class="footer">
            Sistem Informasi Pengelolaan dan Monitoring Subdomain OPD
            <br>
            Diskominfotik Kabupaten Indragiri Hulu
        </footer>

    </section>
</main>

{{-- =====================================================
     MODAL TAMBAH PETUGAS
===================================================== --}}
<div class="modal" id="addModal">
    <div class="modal-content">

        <div class="modal-header">
            <div>
                <h2>Tambah Akun Petugas</h2>
                <p>
                    Lengkapi informasi berikut untuk membuat akun Petugas baru.
                </p>
            </div>

            <button
                type="button"
                class="close-button"
                onclick="closeModal('addModal')"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('petugas.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap Petugas</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                >
            </div>

            <div class="form-group">
                <label for="nip">NIP</label>
                <input
                    type="text"
                    id="nip"
                    name="nip"
                    class="form-control"
                    placeholder="Masukkan NIP"
                    value="{{ old('nip') }}"
                    required
                    maxlength="30"
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan alamat email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required
                    minlength="8"
                >
                <span class="form-hint">
                    Password minimal terdiri dari 8 karakter.
                </span>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                    minlength="8"
                >
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="secondary-button"
                    onclick="closeModal('addModal')"
                >
                    Batal
                </button>

                <button type="submit" class="primary-button">
                    <i class="bi bi-person-plus-fill"></i>
                    Simpan Petugas
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =====================================================
     MODAL UBAH PASSWORD PETUGAS
===================================================== --}}
<div class="modal" id="passwordModal">
    <div class="modal-content">

        <div class="modal-header">
            <div>
                <h2>Ubah Password Petugas</h2>
                <p id="passwordUserName">
                    Masukkan password baru untuk akun Petugas.
                </p>
            </div>

            <button
                type="button"
                class="close-button"
                onclick="closeModal('passwordModal')"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="passwordForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="new_password">Password Baru</label>
                <input
                    type="password"
                    id="new_password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password baru"
                    required
                    minlength="8"
                >
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">
                    Konfirmasi Password Baru
                </label>
                <input
                    type="password"
                    id="new_password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required
                    minlength="8"
                >
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="secondary-button"
                    onclick="closeModal('passwordModal')"
                >
                    Batal
                </button>

                <button type="submit" class="primary-button">
                    <i class="bi bi-key-fill"></i>
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =====================================================
     MODAL DETAIL OPD
===================================================== --}}
<div class="modal" id="detailOpdModal">
    <div class="modal-content">

        <div class="modal-header">
            <div>
                <h2>Detail Akun OPD</h2>
                <p>Informasi akun Perangkat Daerah yang terdaftar.</p>
            </div>

            <button
                type="button"
                class="close-button"
                onclick="closeModal('detailOpdModal')"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Nama Perangkat Daerah</span>
                <strong id="detailOpdNama">-</strong>
            </div>

            <div class="detail-item">
                <span>Nama Pengguna</span>
                <strong id="detailOpdUser">-</strong>
            </div>

            <div class="detail-item">
                <span>NIP</span>
                <strong id="detailOpdNip">-</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong id="detailOpdEmail">-</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Terdaftar</span>
                <strong id="detailOpdTanggal">-</strong>
            </div>
        </div>

        <div class="modal-actions">
            <button
                type="button"
                class="primary-button"
                onclick="closeModal('detailOpdModal')"
            >
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- =====================================================
     MODAL EDIT AKUN OPD
===================================================== --}}
<div class="modal" id="editOpdModal">
    <div class="modal-content">

        <div class="modal-header">
            <div>
                <h2>Edit Akun OPD</h2>
                <p>Ubah informasi akun Perangkat Daerah.</p>
            </div>

            <button
                type="button"
                class="close-button"
                onclick="closeModal('editOpdModal')"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="editOpdForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="edit_opd_name">Nama Pengguna</label>
                <input
                    type="text"
                    id="edit_opd_name"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama pengguna"
                    required
                    maxlength="255"
                >
            </div>

            <div class="form-group">
                <label for="edit_opd_nip">NIP</label>
                <input
                    type="text"
                    id="edit_opd_nip"
                    name="nip"
                    class="form-control"
                    placeholder="Masukkan NIP"
                    required
                    maxlength="30"
                >
            </div>

            <div class="form-group">
                <label for="edit_opd_email">Email</label>
                <input
                    type="email"
                    id="edit_opd_email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan alamat email"
                    required
                >
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="secondary-button"
                    onclick="closeModal('editOpdModal')"
                >
                    Batal
                </button>

                <button type="submit" class="primary-button">
                    <i class="bi bi-save-fill"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =====================================================
     MODAL UBAH PASSWORD OPD
===================================================== --}}
<div class="modal" id="opdPasswordModal">
    <div class="modal-content">

        <div class="modal-header">
            <div>
                <h2>Ubah Password OPD</h2>
                <p id="opdPasswordUserName">
                    Masukkan password baru untuk akun OPD.
                </p>
            </div>

            <button
                type="button"
                class="close-button"
                onclick="closeModal('opdPasswordModal')"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="opdPasswordForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="opd_new_password">Password Baru</label>
                <input
                    type="password"
                    id="opd_new_password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password baru"
                    required
                    minlength="8"
                >
                <span class="form-hint">
                    Password minimal terdiri dari 8 karakter.
                </span>
            </div>

            <div class="form-group">
                <label for="opd_new_password_confirmation">
                    Konfirmasi Password Baru
                </label>
                <input
                    type="password"
                    id="opd_new_password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required
                    minlength="8"
                >
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="secondary-button"
                    onclick="closeModal('opdPasswordModal')"
                >
                    Batal
                </button>

                <button type="submit" class="primary-button">
                    <i class="bi bi-key-fill"></i>
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // MEMBUKA MODAL
    function openModal(id) {
        document.getElementById(id).classList.add('show');
    }

    // MENUTUP MODAL
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    // MODAL UBAH PASSWORD PETUGAS
    function openPasswordModal(action, name) {
        const form = document.getElementById('passwordForm');

        form.action = action;
        form.reset();

        document.getElementById('passwordUserName').textContent =
            'Mengubah password akun: ' + name;

        openModal('passwordModal');
    }

    // MODAL DETAIL OPD
    function openDetailModal(data) {
        document.getElementById('detailOpdNama').textContent =
            data.opd ?? '-';

        document.getElementById('detailOpdUser').textContent =
            data.name ?? '-';

        document.getElementById('detailOpdNip').textContent =
            data.nip ?? '-';

        document.getElementById('detailOpdEmail').textContent =
            data.email ?? '-';

        document.getElementById('detailOpdTanggal').textContent =
            data.date ?? '-';

        openModal('detailOpdModal');
    }

    // MODAL EDIT AKUN OPD
    function openOpdEditModal(action, data) {
        const form = document.getElementById('editOpdForm');

        form.action = action;
        form.reset();

        document.getElementById('edit_opd_name').value =
            data.name ?? '';

        document.getElementById('edit_opd_nip').value =
            data.nip ?? '';

        document.getElementById('edit_opd_email').value =
            data.email ?? '';

        openModal('editOpdModal');
    }

    // MODAL UBAH PASSWORD OPD
    function openOpdPasswordModal(action, name) {
        const form = document.getElementById('opdPasswordForm');

        form.action = action;
        form.reset();

        document.getElementById('opdPasswordUserName').textContent =
            'Mengubah password akun: ' + name;

        openModal('opdPasswordModal');
    }

    // MENUTUP MODAL KETIKA AREA LUAR MODAL DIKLIK
    document.querySelectorAll('.modal').forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        });
    });

    // MENUTUP MODAL MENGGUNAKAN TOMBOL ESCAPE
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.show').forEach(function(modal) {
                modal.classList.remove('show');
            });
        }
    });
</script>

</body>
</html>
