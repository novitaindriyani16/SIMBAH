
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AO Dana - Bank Bahari')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F4F8FD;
            color: #334155;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar {
            background: #082B5C;
            color: #fff;
            padding: 15px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 3px 12px rgba(8, 43, 92, 0.15);
        }

        /* BRAND DAN LOGO */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            background: #fff;
            padding: 2px;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .brand p {
            font-size: 13px;
            line-height: 1.5;
            opacity: 0.9;
        }

        /* INFORMASI PENGGUNA */
        .user-area {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-size: 14px;
            font-weight: 700;
        }

        .user-role {
            font-size: 12px;
            opacity: 0.85;
            margin-top: 4px;
        }

        /* TOMBOL LOGOUT */
        .logout-btn {
            background: #fff;
            color: #082B5C;
            border: 1px solid #fff;
            padding: 9px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s ease, color .2s ease;
        }

        .logout-btn:hover {
            background: #DCEBFA;
            border-color: #DCEBFA;
            color: #082B5C;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar {
                padding: 14px 5%;
                flex-wrap: wrap;
            }

            .brand {
                flex: 1;
            }

            .brand h2 {
                font-size: 19px;
            }

            .brand p {
                font-size: 11px;
            }

            .brand img {
                width: 42px;
                height: 42px;
            }

            .user-area {
                width: 100%;
                justify-content: space-between;
                padding-top: 12px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }

            .user-info {
                text-align: left;
            }
        }

        @media (max-width: 400px) {
            .brand h2 {
                font-size: 17px;
            }

            .brand p {
                max-width: 230px;
            }

            .logout-btn {
                padding: 8px 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <div class="navbar">

        <div class="brand">
            <img
                src="{{ asset('storage/images/bpr1.jpeg') }}"
                alt="Logo Bank Bahari"
            >

            <div>
                <h2>Bank Bahari</h2>
                <p>Sistem Informasi Monitoring Tabungan Bank Bahari (SIMBAH)</p>
            </div>
        </div>

        <div class="user-area">

            <div class="user-info">
                <div class="user-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="user-role">
                    Account Officer Dana
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>

        </div>

    </div>

    {{-- ISI HALAMAN --}}
    @yield('content')

    @stack('scripts')

</body>

</html>
