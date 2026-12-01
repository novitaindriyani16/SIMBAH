@extends('kepala.layouts.app')

@section('title', 'Tambah Nasabah - Bank Bahari')

@section('content')

<style>

    /* =========================
       CONTAINER
    ========================= */

    .nasabah-container {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
    }


    /* =========================
       BOX
    ========================= */

    .nasabah-box {
        background: white;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,.07);
    }


    /* =========================
       HEADER
    ========================= */

    .nasabah-box h1 {
        color: #082B5C;
        margin-bottom: 10px;
        font-size: 28px;
    }

    .subtitle {
        color: #777;
        font-size: 14px;
        margin-bottom: 30px;
    }


    /* =========================
       LABEL
    ========================= */

    .nasabah-box label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }


    /* =========================
       INPUT
    ========================= */

    .nasabah-box input,
    .nasabah-box textarea,
    .nasabah-box select {
        width: 100%;
        padding: 13px;
        border: 1px solid #D6E3F3;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 15px;
        font-family: Arial, sans-serif;
        background: white;
    }

    .nasabah-box input:focus,
    .nasabah-box textarea:focus,
    .nasabah-box select:focus {
        outline: none;
        border-color: #0D6EFD;
        box-shadow: 0 0 0 2px rgba(13,110,253,.10);
    }


    /* =========================
       TEXTAREA
    ========================= */

    .nasabah-box textarea {
        height: 100px;
        resize: vertical;
    }


    /* =========================
       BUTTON
    ========================= */

    .btn {
        padding: 12px 20px;
        background: #082B5C;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        font-weight: bold;
        transition: .2s ease;
    }

    .btn:hover {
        background: #0D6EFD;
        color: white;
    }

    .back {
        margin-left: 10px;
        background: #082B5C;
        color: white;
        border: none;
    }

    .back:hover {
        background: #0D6EFD;
        color: white;
    }


    /* =========================
       ERROR
    ========================= */

    .error {
        background: #ffe5e5;
        color: #c00;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        line-height: 1.7;
    }

    .required {
        color: red;
    }


    /* =========================
       INFO
    ========================= */

    .info {
        background: #F4F8FD;
        border-left: 4px solid #082B5C;
        padding: 14px;
        border-radius: 7px;
        margin-bottom: 25px;
        color: #24364B;
        font-size: 13px;
        line-height: 1.6;
    }


    /* =========================
       NOMOR REKENING
    ========================= */

    .rekening-box {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 10px;
    }

    .rekening-prefix {
        width: 90px;
        padding: 13px;
        background: #DCEBFA;
        border: 1px solid #0D6EFD;
        color: #082B5C;
        border-radius: 8px;
        font-size: 17px;
        font-weight: bold;
        text-align: center;
    }

    .rekening-input {
        flex: 1;
        margin-bottom: 0 !important;
    }

    .rekening-preview {
        margin-bottom: 20px;
        padding: 12px 15px;
        background: #F4F8FD;
        border-radius: 8px;
        color: #666;
        font-size: 14px;
    }

    .rekening-preview strong {
        color: #082B5C;
        font-size: 17px;
    }

    .rekening-info {
        color: #777;
        font-size: 13px;
        margin-bottom: 20px;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width: 700px) {
        .nasabah-container {
            width: 100%;
        }

        .nasabah-box {
            padding: 25px;
        }

        .rekening-box {
            gap: 7px;
        }

        .rekening-prefix {
            width: 75px;
        }
    }

</style>


<div class="nasabah-container">

    <div class="nasabah-box">

        <h1>
            Tambah Nasabah
        </h1>

        <p class="subtitle">
            Tambahkan data nasabah beserta jenis tabungan dan nomor rekening.
        </p>

        {{-- ERROR --}}

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>
                        {{ $error }}
                    </div>
                @endforeach
            </div>
        @endif

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <div class="info">
            Pilih jenis tabungan terlebih dahulu.
            Awalan nomor rekening akan otomatis mengikuti jenis tabungan
            yang dipilih. Anda hanya perlu mengisi angka bagian belakang
            nomor rekening.
        </div>

        <form
            action="{{ route('kepala.nasabah.store') }}"
            method="POST"
        >

            @csrf

            {{-- =========================
                 1. NAMA NASABAH
            ========================== --}}

            <label>
                1. Nama Nasabah
                <span class="required">*</span>
            </label>

            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama nasabah"
                value="{{ old('nama') }}"
                required
            >

            {{-- =========================
                 2. ALAMAT NASABAH
            ========================== --}}

            <label>
                2. Alamat Nasabah
                <span class="required">*</span>
            </label>

            <textarea
                name="alamat"
                placeholder="Masukkan alamat lengkap nasabah"
                required
            >{{ old('alamat') }}</textarea>

            {{-- =========================
                 3. JENIS TABUNGAN
            ========================== --}}

            <label>
                3. Jenis Tabungan
                <span class="required">*</span>
            </label>

            <select
                name="jenis_tabungan"
                id="jenis_tabungan"
                required
            >

                <option value="">
                    -- Pilih Jenis Tabungan --
                </option>

                <option
                    value="Tabungan Simpel"
                    data-prefix="003"
                    {{ old('jenis_tabungan') == 'Tabungan Simpel' ? 'selected' : '' }}
                >
                    Tabungan Simpel
                </option>

                <option
                    value="Tabunganku"
                    data-prefix="001"
                    {{ old('jenis_tabungan') == 'Tabunganku' ? 'selected' : '' }}
                >
                    Tabunganku
                </option>

                <option
                    value="Tabungan (Tambah)"
                    data-prefix="004"
                    {{ old('jenis_tabungan') == 'Tabungan (Tambah)' ? 'selected' : '' }}
                >
                    Tabungan (Tambah)
                </option>

                <option
                    value="Siraya"
                    data-prefix="002"
                    {{ old('jenis_tabungan') == 'Siraya' ? 'selected' : '' }}
                >
                    Siraya
                </option>

                <option
                    value="Takuba"
                    data-prefix="005"
                    {{ old('jenis_tabungan') == 'Takuba' ? 'selected' : '' }}
                >
                    Takuba
                </option>

            </select>

            {{-- =========================
                 4. NOMOR REKENING
            ========================== --}}

            <label>
                4. Nomor Rekening
                <span class="required">*</span>
            </label>

            <div class="rekening-box">

                {{-- AWALAN OTOMATIS --}}

                <div
                    class="rekening-prefix"
                    id="rekeningPrefix"
                >
                    ---
                </div>

                {{-- ANGKA BELAKANG --}}

                <input
                    type="text"
                    name="nomor_belakang"
                    id="nomor_belakang"
                    class="rekening-input"
                    placeholder="Masukkan 4 angka belakang"
                    value="{{ old('nomor_belakang') }}"
                    maxlength="4"
                    inputmode="numeric"
                    required
                >

            </div>

            <div class="rekening-info">
                Awalan rekening otomatis berdasarkan jenis tabungan.
                Masukkan 4 angka terakhir rekening.
            </div>

            {{-- =========================
                 PREVIEW
            ========================== --}}

            <div class="rekening-preview">
                Nomor rekening lengkap:
                <strong id="rekeningPreview">
                    ---
                </strong>
            </div>

            {{-- =========================
                 BUTTON
            ========================== --}}

            <button
                type="submit"
                class="btn"
            >
                Simpan Nasabah
            </button>

            <a
                href="{{ route('kepala.nasabah') }}"
                class="btn back"
            >
                Kembali
            </a>

        </form>

    </div>

</div>


<script>

    const jenisTabungan =
        document.getElementById('jenis_tabungan');

    const nomorBelakang =
        document.getElementById('nomor_belakang');

    const rekeningPrefix =
        document.getElementById('rekeningPrefix');

    const rekeningPreview =
        document.getElementById('rekeningPreview');

    function updateNomorRekening() {

        const selectedOption =
            jenisTabungan.options[
                jenisTabungan.selectedIndex
            ];

        const prefix =
            selectedOption.getAttribute('data-prefix');

        if (prefix) {

            rekeningPrefix.textContent =
                prefix;

            let angkaBelakang =
                nomorBelakang.value;

            rekeningPreview.textContent =
                prefix + angkaBelakang;

        } else {

            rekeningPrefix.textContent =
                '---';

            rekeningPreview.textContent =
                '---';

        }

    }

    // Ketika jenis tabungan dipilih

    jenisTabungan.addEventListener(
        'change',
        updateNomorRekening
    );

    // Ketika angka belakang diketik

    nomorBelakang.addEventListener(
        'input',
        function () {

            // Hanya boleh angka

            this.value =
                this.value.replace(
                    /[^0-9]/g,
                    ''
                );

            updateNomorRekening();

        }
    );

    // Jalankan ketika halaman pertama kali dibuka

    updateNomorRekening();

</script>

@endsection
