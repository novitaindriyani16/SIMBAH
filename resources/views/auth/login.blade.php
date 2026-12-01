<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIMBAH - Bank Bahari</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;

            background:
                linear-gradient(
                    120deg,
                    rgba(5, 39, 91, 0.65),
                    rgba(26, 112, 196, 0.35)
                ),
                url("{{ asset('storage/images/kantor.jpeg') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 35px 20px;
            overflow-x: hidden;
            position: relative;
        }

        body::before,
        body::after {
            display: none;
        }

        /* WRAPPER UTAMA */

        .login-wrapper {
            width: 100%;
            max-width: 950px;
            position: relative;
            z-index: 1;
        }

        /* KONTEN LOGIN */

        .login-content {
            display: grid;
            grid-template-columns: 1fr 430px;
            align-items: center;
            gap: 45px;
        }

        /* BAGIAN SAMBUTAN */

        .welcome-section {
            color: #ffffff;
            padding: 20px 0;
        }

        .welcome-section .eyebrow {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #c8e5ff;
            margin-bottom: 18px;
            font-weight: 600;
        }

        .welcome-section h1 {
            font-size: 38px;
            line-height: 1.3;
            font-weight: 750;
            margin-bottom: 18px;
        }

        .welcome-section h1 span {
            color: #bfe2ff;
        }

        .welcome-section p {
            font-size: 15px;
            line-height: 1.9;
            color: #e2f1ff;
            max-width: 380px;
        }

        .welcome-line {
            width: 65px;
            height: 4px;
            border-radius: 10px;
            background: #8fd0ff;
            margin-top: 25px;
        }

        /* KOTAK LOGIN TRANSPARAN */

        .login-card {
            width: 100%;

            background: rgba(8, 24, 48, 0.48);

            border-radius: 20px;
            overflow: hidden;

            border: 1px solid rgba(255, 255, 255, 0.22);

            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.25);
        }

        /* BAGIAN ATAS LOGIN */

        .login-top {
            background: transparent;
            color: white;
            text-align: center;
            position: relative;
        }

        /* BAGIAN LOGO */

        .login-logos {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 35px;
            padding: 25px 20px 10px;

            background: transparent;
            border: none;
        }

        .login-logos img {
            display: block;
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .login-logos .logo-simbah {
            width: 75px;
            height: 70px;
            object-fit: contain;
        }

        /* BAGIAN JUDUL LOGIN */

        .login-card-header {
            background: transparent;
            padding: 15px 30px 25px;
            text-align: center;
            color: #ffffff;
        }

        .login-card-header h2 {
            font-size: 29px;
            font-weight: 750;
            margin-bottom: 7px;
        }

        .login-card-header p {
            font-size: 13px;
            color: #e5f2ff;
        }

        /* FORM LOGIN */

        .login-form {
            padding: 25px 30px 30px;
            background: transparent;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 650;
            color: #ffffff;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #2764a9;
            font-size: 18px;
            z-index: 1;
        }

        /* INPUT EMAIL DAN PASSWORD */

        .form-control {
            width: 100%;
            height: 49px;

            padding: 0 15px 0 44px;

            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 9px;

            background: rgba(255, 255, 255, 0.92);

            font-size: 14px;
            color: #16365f;

            outline: none;
            transition: 0.2s ease;
        }

        .form-control:focus {
            border-color: #2879cf;
            background: #ffffff;

            box-shadow:
                0 0 0 3px rgba(40, 121, 207, 0.25);
        }

        .form-control::placeholder {
            color: #8b9db5;
        }

        /* PESAN ERROR */

        .error-message {
            background: rgba(255, 240, 240, 0.95);
            border: 1px solid #ffd0d0;
            color: #b42318;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* TOMBOL LOGIN */

        .login-button {
            width: 100%;
            height: 49px;

            border: none;
            border-radius: 9px;

            background: linear-gradient(
                100deg,
                #08438f,
                #086bc3
            );

            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.25s ease;

            box-shadow:
                0 5px 12px rgba(8, 67, 143, 0.25);
        }

        .login-button:hover {
            background: linear-gradient(
                100deg,
                #062f6c,
                #0758a6
            );

            transform: translateY(-2px);

            box-shadow:
                0 8px 18px rgba(8, 67, 143, 0.35);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* FOOTER LOGIN */

        .login-footer {
            text-align: center;
            padding: 0 25px 25px;
            font-size: 12px;
            color: #e2eaff;
            background: transparent;
        }

        .login-footer strong {
            color: #ffffff;
        }

        /* COPYRIGHT */

        .copyright {
            text-align: center;
            color: #e4f1ff;
            font-size: 12px;
            margin-top: 27px;
        }

        /* RESPONSIVE TABLET DAN HP */

        @media (max-width: 800px) {

            .login-content {
                grid-template-columns: 1fr;
                gap: 25px;
                max-width: 440px;
                margin: auto;
            }

            .welcome-section {
                text-align: center;
                padding: 0;
            }

            .welcome-section h1 {
                font-size: 29px;
            }

            .welcome-section p {
                margin: auto;
            }

            .welcome-line {
                margin: 20px auto 0;
            }

            .login-logos {
                gap: 25px;
                padding: 20px 15px 10px;
            }

            .login-logos img,
            .login-logos .logo-simbah {
                width: 65px;
                height: 60px;
            }

            .login-form {
                padding: 25px 22px;
            }
        }

        @media (max-width: 420px) {

            body {
                padding: 25px 15px;
            }

            .login-logos {
                gap: 20px;
                padding: 18px 15px 10px;
            }

            .login-logos img,
            .login-logos .logo-simbah {
                width: 55px;
                height: 55px;
            }

            .welcome-section h1 {
                font-size: 25px;
            }
        }

    </style>
</head>

<body>

    <main class="login-wrapper">

        <section class="login-content">

            <!-- BAGIAN SAMBUTAN -->

            <div class="welcome-section">

                <div class="eyebrow">
                    <!--Sistem Informasi-->
                </div>

                <h1>
                    Selamat Datang di
                    <span>SIMBAH</span>
                </h1>

                <p>
                    Sistem Informasi Rekap Tabungan Bank Bahari
                    Kota Tegal untuk membantu pengelolaan data
                    tabungan dan pemantauan realisasi AO Dana
                    secara lebih mudah, tertib, dan efisien.
                </p>

                <div class="welcome-line"></div>

            </div>


            <!-- KOTAK LOGIN TRANSPARAN -->

            <div class="login-card">

                <!-- BAGIAN ATAS LOGIN -->

                <div class="login-top">

                    <!-- LOGO BPR DAN SIMBAH -->

                    <div class="login-logos">

                        <img
                            src="{{ asset('storage/images/bpr.png') }}"
                            alt="Logo BPR Bank Bahari"
                            class="logo-bpr"
                        >

                        <img
                            src="{{ asset('storage/images/simbah2.png') }}"
                            alt="Logo SIMBAH"
                            class="logo-simbah"
                        >

                    </div>

                    <!-- JUDUL LOGIN -->

                    <div class="login-card-header">

                        <h2>Login</h2>

                        <p>
                            BPR Bank Bahari Kota Tegal
                        </p>

                    </div>

                </div>


                <!-- FORM LOGIN -->

                <form
                    class="login-form"
                    action="{{ url('/login') }}"
                    method="POST"
                >

                    @csrf

                    <!-- PESAN ERROR SESSION -->

                    @if (session('error'))

                        <div class="error-message">
                            {{ session('error') }}
                        </div>

                    @endif


                    <!-- PESAN ERROR VALIDASI -->

                    @if ($errors->any())

                        <div class="error-message">

                            @foreach ($errors->all() as $error)

                                <div>
                                    {{ $error }}
                                </div>

                            @endforeach

                        </div>

                    @endif


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                &#9993;
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                &#128274;
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                    </div>


                    <!-- TOMBOL LOGIN -->

                    <button
                        type="submit"
                        class="login-button"
                    >
                        Login &nbsp; &#8594;
                    </button>

                </form>


                <!-- FOOTER FORM -->

                <div class="login-footer">

                    Akses sistem khusus pengguna

                    <strong>
                        Bank Bahari
                    </strong>

                </div>

            </div>

        </section>


        <!-- COPYRIGHT -->

        <footer class="copyright">

            &copy; {{ date('Y') }}
            SIMBAH - BPR Bank Bahari Kota Tegal

        </footer>

    </main>

</body>
</html>