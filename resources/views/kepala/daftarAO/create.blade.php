@extends('kepala.layouts.app')

@section('content')

<style>
    .ao-create-page {
        max-width: 850px;
        margin: 0 auto;
        padding: 10px 0 30px;
    }

    .ao-create-header {
        margin-bottom: 25px;
    }

    .ao-create-header h2 {
        margin: 0 0 8px;
        color: #082B5C;
        font-size: 28px;
        font-weight: 700;
    }

    .ao-create-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .ao-create-card {
        background: #fff;
        border: 1px solid #D6E3F3;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(8, 43, 92, 0.07);
        overflow: hidden;
    }

    .ao-create-card-header {
        padding: 20px 26px;
        border-bottom: 1px solid #D6E3F3;
        background: linear-gradient(135deg, #082B5C, #164B8D);
    }

    .ao-create-card-header h3 {
        margin: 0;
        color: #fff;
        font-size: 18px;
        font-weight: 700;
    }

    .ao-create-card-body {
        padding: 28px;
    }

    .ao-form-group {
        margin-bottom: 22px;
    }

    .ao-form-group label {
        display: block;
        margin-bottom: 9px;
        color: #183B66;
        font-size: 14px;
        font-weight: 600;
    }

    .ao-form-group input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #C6D5E8;
        border-radius: 8px;
        background: #fff;
        color: #183B66;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .ao-form-group input:focus {
        border-color: #0D6EFD;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.13);
    }

    .ao-form-group input::placeholder {
        color: #94a3b8;
    }

    .ao-form-help {
        display: block;
        margin-top: 7px;
        color: #64748b;
        font-size: 12px;
    }

    .ao-form-error {
        margin-bottom: 22px;
        padding: 14px 18px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 14px;
    }

    .ao-form-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .ao-form-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #D6E3F3;
    }

    .ao-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 190px;
        box-sizing: border-box;
        padding: 12px 20px;
        border: 1px solid #082B5C;
        border-radius: 8px;
        background: #082B5C;
        color: #fff !important;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s;
    }

    .ao-btn:hover {
        background: #0D6EFD;
        border-color: #0D6EFD;
    }

    .ao-btn:focus-visible {
        outline: 3px solid rgba(13, 110, 253, 0.25);
        outline-offset: 2px;
    }

    @media (max-width: 600px) {
        .ao-create-page {
            padding: 5px 0 20px;
        }

        .ao-create-header h2 {
            font-size: 23px;
        }

        .ao-create-card-body {
            padding: 20px;
        }

        .ao-create-card-header {
            padding: 18px 20px;
        }

        .ao-btn {
            width: 100%;
        }

        .ao-form-actions {
            align-items: stretch;
        }
    }
</style>

<div class="ao-create-page">

    <div class="ao-create-header">
        <h2>Tambah AO Dana</h2>
        <p>Tambahkan akun Account Officer Dana untuk Bank Bahari.</p>
    </div>

    <div class="ao-create-card">

        <div class="ao-create-card-header">
            <h3>Form Tambah AO Dana</h3>
        </div>

        <div class="ao-create-card-body">

            @if ($errors->any())
                <div class="ao-form-error">
                    <strong>Data belum dapat disimpan.</strong>
                    <ul style="margin-top: 8px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kepala.ao.store') }}" method="POST">
                @csrf

                <div class="ao-form-group">
                    <label for="name">Nama AO Dana</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap AO Dana"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="ao-form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Contoh: sugeng@gmail.com"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >
                    <span class="ao-form-help">
                        Email digunakan untuk login ke sistem.
                    </span>
                </div>

                <div class="ao-form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password minimal 6 karakter"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="ao-form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan kembali password"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="ao-form-actions">
                    <button type="submit" class="ao-btn">
                        Simpan AO Dana
                    </button>

                    <a
                        href="{{ route('kepala.ao.index') }}"
                        class="ao-btn"
                    >
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
