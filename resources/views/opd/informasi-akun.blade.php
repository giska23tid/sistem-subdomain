
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Akun OPD</title>

    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            background: #f3f6fb;
            color: #172b4d;
        }

        button, input {
            font-family: inherit;
        }

        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            padding: 34px 38px 45px;
        }

        /* HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .header-text {
            max-width: 700px;
        }

        .page-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #2872ad;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .page-header h1 {
            color: #123b65;
            font-size: 27px;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #718096;
            font-size: 13px;
            line-height: 1.7;
        }

        .header-icon {
            width: 54px;
            height: 54px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            color: #1769a6;
            background: #e5f1fc;
            border-radius: 15px;
            font-size: 25px;
        }

        /* ALERT */
        .success-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 18px;
            margin-bottom: 22px;
            color: #08744d;
            background: #e9f8f0;
            border: 1px solid #c9ebd8;
            border-radius: 11px;
        }

        .success-alert i {
            font-size: 21px;
            margin-top: 1px;
        }

        .success-alert strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .success-alert p {
            font-size: 12px;
            line-height: 1.6;
        }

        .error-alert {
            padding: 15px 18px;
            margin-bottom: 22px;
            color: #a72e38;
            background: #fff0f1;
            border: 1px solid #f5d1d4;
            border-radius: 11px;
            font-size: 12px;
            line-height: 1.8;
        }

        .error-alert strong {
            display: block;
            margin-bottom: 5px;
        }

        .error-alert ul {
            padding-left: 19px;
        }

        /* INFORMATION BANNER */
        .info-banner {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 19px;
            margin-bottom: 22px;
            background: #eaf4fd;
            border: 1px solid #cfe5f8;
            border-radius: 12px;
        }

        .info-icon {
            color: #1769a6;
            font-size: 20px;
            margin-top: 1px;
        }

        .info-banner strong {
            display: block;
            color: #174b78;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .info-banner p {
            color: #52718e;
            font-size: 12px;
            line-height: 1.7;
        }

        /* CONTENT CARD */
        .content-card {
            max-width: 950px;
            margin: 0 auto 22px;
            background: #fff;
            border: 1px solid #e2eaf2;
            border-radius: 16px;
            box-shadow: 0 5px 22px rgba(23, 55, 90, .045);
            overflow: hidden;
        }

        .card-heading {
            padding: 23px 28px;
            border-bottom: 1px solid #edf1f6;
        }

        .card-heading h2 {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #123b65;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-heading h2 i {
            color: #2878b8;
        }

        .card-heading p {
            color: #8290a3;
            font-size: 12px;
            line-height: 1.6;
        }

        .card-body {
            padding: 27px 28px 30px;
        }

        /* PROFILE */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px;
            margin-bottom: 25px;
            background: #f5f8fc;
            border: 1px solid #e1e8f2;
            border-radius: 11px;
        }

        .profile-avatar {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #1769a6;
            background: #e3f0fc;
            border-radius: 50%;
            font-size: 25px;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;
            color: #123b65;
            font-size: 15px;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .profile-info span {
            color: #8290a3;
            font-size: 12px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .profile-field {
            min-width: 0;
        }

        .field-label {
            display: block;
            color: #8290a3;
            font-size: 11px;
            font-weight: 650;
            margin-bottom: 7px;
        }

        .field-value {
            min-height: 44px;
            display: flex;
            align-items: center;
            padding: 11px 13px;
            color: #344b68;
            background: #f8fafc;
            border: 1px solid #e2e9f1;
            border-radius: 9px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            color: #344b68;
            font-size: 12px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .required {
            color: #dc515b;
            margin-left: 2px;
        }

        .input-control {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            color: #243c59;
            background: #fff;
            border: 1px solid #d8e1ec;
            border-radius: 9px;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        .input-control:focus {
            border-color: #3987c4;
            box-shadow: 0 0 0 3px rgba(57, 135, 196, .11);
        }

        .input-control::placeholder {
            color: #a5afbd;
        }

        .field-note {
            color: #8a97a8;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 7px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .input-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            color: #8290a3;
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        /* BUTTON */
        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary {
            color: #fff;
            background: #1769a6;
            border-color: #1769a6;
            box-shadow: 0 3px 8px rgba(23, 105, 166, .15);
        }

        .btn-primary:hover {
            background: #125486;
            transform: translateY(-1px);
        }

        .btn-secondary {
            color: #52657c;
            background: #fff;
            border-color: #d7e0e9;
        }

        .btn-secondary:hover {
            background: #f3f6fa;
        }

        .btn-danger {
            color: #fff;
            background: #dc515b;
            border-color: #dc515b;
        }

        .btn-danger:hover {
            background: #c43c46;
            transform: translateY(-1px);
        }

        /* LOGOUT */
        .logout-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .logout-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .logout-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #c43c46;
            background: #fff0f1;
            border-radius: 10px;
            font-size: 20px;
        }

        .logout-info strong {
            display: block;
            color: #304762;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .logout-info p {
            color: #8290a3;
            font-size: 11px;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .main-content {
                padding: 27px 22px 35px;
            }
        }

        @media (max-width: 760px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 22px 17px 30px;
            }
        }

        @media (max-width: 560px) {
            .main-content {
                padding: 18px 12px 25px;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .header-icon {
                width: 43px;
                height: 43px;
                font-size: 20px;
            }

            .card-heading {
                padding: 19px 17px;
            }

            .card-body {
                padding: 21px 16px;
            }

            .profile-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .logout-content {
                align-items: flex-start;
                flex-direction: column;
            }

            .logout-content form,
            .logout-content .btn {
                width: 100%;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.sidebar', ['role' => 'opd'])

    <main class="main-content">

        {{-- HEADER --}}
        <header class="page-header">
            <div class="header-text">
                <div class="page-eyebrow">
                    <i class="bi bi-building"></i>
                    AREA PERANGKAT DAERAH
                </div>

                <h1>Informasi Akun</h1>

                <p>
                    Lihat informasi profil dan kelola keamanan akun
                    Perangkat Daerah yang digunakan untuk mengakses
                    Sistem Informasi Subdomain.
                </p>
            </div>

            <div class="header-icon">
                <i class="bi bi-person-circle"></i>
            </div>
        </header>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="success-alert" role="status">
                <i class="bi bi-check-circle-fill"></i>

                <div>
                    <strong>Berhasil!</strong>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="error-alert" role="alert">
                <strong>
                    <i class="bi bi-exclamation-circle-fill"></i>
                    Perubahan password belum berhasil:
                </strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI --}}
        <div class="info-banner">
            <i class="bi bi-info-circle-fill info-icon"></i>

            <div>
                <strong>Informasi Pengelolaan Akun</strong>
                <p>
                    Halaman ini digunakan untuk melihat informasi akun
                    Perangkat Daerah dan mengubah password. Pastikan
                    informasi akun yang ditampilkan sudah sesuai.
                </p>
            </div>
        </div>

        {{-- INFORMASI PROFIL --}}
        <section class="content-card">

            <div class="card-heading">
                <h2>
                    <i class="bi bi-person-vcard"></i>
                    Informasi Profil
                </h2>

                <p>
                    Informasi identitas akun yang terdaftar dalam sistem.
                </p>
            </div>

            <div class="card-body">

                <div class="profile-header">
                    <div class="profile-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="profile-info">
                        <strong>{{ $user->name }}</strong>
                        <span>
                            <i class="bi bi-building"></i>
                            Akun Perangkat Daerah
                        </span>
                    </div>
                </div>

                <div class="profile-grid">

                    <div class="profile-field">
                        <label class="field-label">Nama Lengkap</label>
                        <div class="field-value">
                            {{ $user->name }}
                        </div>
                    </div>

                    <div class="profile-field">
                        <label class="field-label">NIP</label>
                        <div class="field-value">
                            {{ $user->nip ?? '-' }}
                        </div>
                    </div>

                    <div class="profile-field">
                        <label class="field-label">Email</label>
                        <div class="field-value">
                            {{ $user->email }}
                        </div>
                    </div>

                    <div class="profile-field">
                        <label class="field-label">Perangkat Daerah</label>
                        <div class="field-value">
                            {{ $user->opd->nama_opd ?? ($user->opd->nama ?? '-') }}
                        </div>
                    </div>

                </div>

                <p class="field-note">
                    Informasi profil ditampilkan berdasarkan data akun
                    yang terdaftar dan belum dapat diubah melalui halaman ini.
                </p>

            </div>
        </section>

        {{-- UBAH PASSWORD --}}
        <section class="content-card">

            <div class="card-heading">
                <h2>
                    <i class="bi bi-shield-lock"></i>
                    Keamanan Akun
                </h2>

                <p>
                    Ubah password akun untuk menjaga keamanan akses sistem.
                </p>
            </div>

            <div class="card-body">

                <form action="{{ route('opd.informasi-akun.password') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="password_lama" class="form-label">
                            Password Lama
                            <span class="required">*</span>
                        </label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="password_lama"
                                   name="password_lama"
                                   class="input-control"
                                   placeholder="Masukkan password lama"
                                   required>

                            <button type="button"
                                    class="toggle-password"
                                    data-target="password_lama"
                                    aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_baru" class="form-label">
                            Password Baru
                            <span class="required">*</span>
                        </label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="password_baru"
                                   name="password_baru"
                                   class="input-control"
                                   placeholder="Masukkan password baru"
                                   minlength="8"
                                   required>

                            <button type="button"
                                    class="toggle-password"
                                    data-target="password_baru"
                                    aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <p class="field-note">
                            Password baru harus terdiri dari minimal 8 karakter.
                        </p>
                    </div>

                    <div class="form-group">
                        <label for="password_baru_confirmation"
                               class="form-label">
                            Konfirmasi Password Baru
                            <span class="required">*</span>
                        </label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="password_baru_confirmation"
                                   name="password_baru_confirmation"
                                   class="input-control"
                                   placeholder="Masukkan kembali password baru"
                                   minlength="8"
                                   required>

                            <button type="button"
                                    class="toggle-password"
                                    data-target="password_baru_confirmation"
                                    aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i>
                            Simpan Perubahan Password
                        </button>
                    </div>

                </form>

            </div>
        </section>

        {{-- KELUAR DARI AKUN --}}
        <section class="content-card">

            <div class="card-heading">
                <h2>
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar dari Akun
                </h2>

                <p>
                    Akhiri sesi penggunaan akun Perangkat Daerah.
                </p>
            </div>

            <div class="card-body">

                <div class="logout-content">

                    <div class="logout-info">
                        <div class="logout-icon">
                            <i class="bi bi-door-open"></i>
                        </div>

                        <div>
                            <strong>Keluar dari Sistem</strong>
                            <p>
                                Pastikan pekerjaan kamu sudah selesai
                                sebelum keluar dari akun.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Apakah kamu yakin ingin keluar dari akun?')">
                            <i class="bi bi-box-arrow-right"></i>
                            Keluar
                        </button>
                    </form>

                </div>

            </div>
        </section>

    </main>

    {{-- SCRIPT TAMPILKAN PASSWORD --}}
    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {

                const input = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }

            });
        });
    </script>

</body>
</html>
