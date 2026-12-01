@extends('kepala.layouts.app')

@section('title', 'Tambah Rekap Tabungan - Bank Bahari')

@section('content')

<style>

    /* =========================
       HEADER
    ========================= */

    .page-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 25px;
    }

    .page-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #DCEBFA;
        color: #082B5C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }

    .page-header h1 {
        font-size: 30px;
        color: #082B5C;
        margin-bottom: 6px;
    }

    .page-header p {
        color: #777;
        font-size: 15px;
    }


    /* =========================
       FORM CARD
    ========================= */

    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 18px rgba(0,0,0,.06);
        padding: 30px;
        max-width: 1100px;
    }


    /* =========================
       FORM 2 KOLOM
    ========================= */

    .form-card form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        column-gap: 25px;
        row-gap: 0;
    }


    /*
       Nomor rekening dibuat
       satu baris penuh
    */

    .form-card .form-group:first-child {
        grid-column: 1 / -1;
    }


    /* =========================
       INFORMASI NASABAH
    ========================= */

    .nasabah-info {
        grid-column: 1 / -1;

        background: #EAF2FC;

        border-left: 5px solid #082B5C;

        padding: 17px 20px;

        border-radius: 8px;

        margin-bottom: 25px;

        color: #24364B;
    }

    .nasabah-info strong {
        color: #082B5C;
    }


    /* =========================
       FORM GROUP
    ========================= */

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;

        font-size: 14px;

        font-weight: bold;

        margin-bottom: 8px;

        color: #24364B;
    }

    .required {
        color: red;
    }


    /* =========================
       INPUT
    ========================= */

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;

        border: 1px solid #D6E3F3;

        border-radius: 8px;

        padding: 12px 14px;

        font-size: 14px;

        outline: none;

        background: white;
    }

    .form-group input,
    .form-group select {
        height: 48px;
    }

    .form-group textarea {
        min-height: 100px;

        resize: vertical;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #0D6EFD;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
    }


    /* =========================
       ERROR
    ========================= */

    .error {
        margin-top: 6px;

        color: #d62828;

        font-size: 12px;
    }


    /* =========================
       BUTTON
    ========================= */

    .button-wrapper {
        grid-column: 1 / -1;

        display: flex;

        gap: 10px;

        margin-top: 25px;
    }

    .btn {
        height: 45px;

        padding: 0 20px;

        border: none;

        border-radius: 8px;

        font-size: 14px;

        font-weight: bold;

        cursor: pointer;

        text-decoration: none;

        display: inline-flex;

        align-items: center;

        justify-content: center;
    }

    .btn-save {
        background: #082B5C;

        color: white;
    }

    .btn-save:hover {
        background: #0D6EFD;
    }

    .btn-back {
        background: #777;

        color: white;
    }

    .btn-back:hover {
        background: #666;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width: 800px) {

        .form-card {
            padding: 20px;
        }

        /*
           Kalau layar mengecil,
           kembali menjadi 1 kolom
        */

        .form-card form {
            grid-template-columns: 1fr;
        }

        .form-card .form-group:first-child,
        .nasabah-info,
        .button-wrapper {
            grid-column: 1;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .page-header p {
            font-size: 13px;
        }

        .button-wrapper {
            flex-direction: column;
        }

        .button-wrapper .btn {
            width: 100%;
        }
    }

</style>


{{-- =====================================================
     HEADER
====================================================== --}}

<div class="page-header">

    <div class="page-icon">
        📝
    </div>

    <div>

        <h1>
            Tambah Rekap Tabungan
        </h1>

        <p>
            Tambahkan data transaksi tabungan nasabah.
        </p>

    </div>

</div>


{{-- =====================================================
     FORM
====================================================== --}}

<div class="form-card">

    <form
        action="{{ route('kepala.rekap.store') }}"
        method="POST"
    >

        @csrf


        {{-- PENCARIAN NASABAH BERDASARKAN NOMOR REKENING --}}

        <div class="form-group">

            <label for="no_rekening_cari">

                Nomor Rekening Nasabah
                <span class="required">*</span>

            </label>

            <div
                style="
                    display:flex;
                    gap:10px;
                    flex-wrap:wrap;
                "
            >

                <input
                    type="text"
                    id="no_rekening_cari"
                    placeholder="Masukkan nomor rekening nasabah"
                    autocomplete="off"
                    style="flex:1; min-width:200px;"
                >

                <button
                    type="button"
                    id="btnCariNasabah"
                    class="btn btn-save"
                >

                    🔍 Cari Nasabah

                </button>

            </div>

            <div
                id="pesanPencarian"
                class="error"
                role="status"
            ></div>

        </div>


        {{-- INFORMASI NASABAH --}}

        <div
            id="informasiNasabah"
            class="nasabah-info"
            style="
                display:none;
                cursor:pointer;
            "
            role="button"
            tabindex="0"
            title="Klik untuk memilih nasabah ini"
        >

            <p>

                <strong>
                    Nomor Rekening:
                </strong>

                <span id="infoRekening"></span>

            </p>


            <p style="margin-top:8px;">

                <strong>
                    Nama Nasabah:
                </strong>

                <span id="infoNama"></span>

            </p>


            <p style="margin-top:8px;">

                <strong>
                    Alamat:
                </strong>

                <span id="infoAlamat"></span>

            </p>


            <p style="margin-top:8px;">

                <strong>
                    Jenis Tabungan:
                </strong>

                <span id="infoJenis"></span>

            </p>


            <p
                style="
                    margin-top:10px;
                    font-size:13px;
                    color:#082B5C;
                "
            >

                👆 Klik bagian ini untuk memilih nasabah

            </p>

        </div>


        {{-- DATA YANG DIKIRIM KE SERVER --}}

        <input
            type="hidden"
            name="nasabah_id"
            id="nasabah_id"
        >

        <input
            type="hidden"
            name="no_rekening"
            id="no_rekening"
        >

        <input
            type="hidden"
            name="jenis_tabungan_hidden"
            id="jenis_tabungan_hidden"
        >


        @error('nasabah_id')

            <div class="error">
                {{ $message }}
            </div>

        @enderror


        @error('no_rekening')

            <div class="error">
                {{ $message }}
            </div>

        @enderror


        @error('jenis_tabungan')

            <div class="error">
                {{ $message }}
            </div>

        @enderror


        {{-- TANGGAL --}}

        <div class="form-group">

            <label>

                Tanggal
                <span class="required">*</span>

            </label>

            <input
                type="date"
                name="tanggal"
                value="{{ old('tanggal', date('Y-m-d')) }}"
                required
            >

            @error('tanggal')

                <div class="error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- JENIS TABUNGAN --}}

        <div class="form-group">

            <label for="jenis_tabungan">

                Jenis Tabungan
                <span class="required">*</span>

            </label>

            <select
                name="jenis_tabungan"
                id="jenis_tabungan"
                class="form-control"
                required
            >

                <option value="">
                    -- Cari Nomor Rekening Dahulu --
                </option>

                <option value="Tabunganku">
                    Tabunganku
                </option>

                <option value="Siraya">
                    Siraya
                </option>

                <option value="Tabungan Simpel">
                    Tabungan Simpel
                </option>

                <option value="Tabungan (Tambah)">
                    Tabungan (Tambah)
                </option>

                <option value="Takuba">
                    Takuba
                </option>

            </select>

        </div>


        {{-- NOMINAL --}}

        <div class="form-group">

            <label>

                Nominal Tabungan
                <span class="required">*</span>

            </label>

            <input
                type="number"
                name="nominal"
                value="{{ old('nominal') }}"
                min="0"
                placeholder="Masukkan nominal tabungan"
                required
            >

            @error('nominal')

                <div class="error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- KETERANGAN --}}

        <div class="form-group">

            <label>
                Keterangan
            </label>

            <textarea
                name="keterangan"
                placeholder="Masukkan keterangan jika diperlukan..."
            >{{ old('keterangan') }}</textarea>

            @error('keterangan')

                <div class="error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- BUTTON --}}

        <div class="button-wrapper">

            <button
                type="submit"
                class="btn btn-save"
            >

                ✓
                Simpan Rekap

            </button>


            <a
                href="{{ route('kepala.rekap') }}"
                class="btn btn-back"
            >

                Kembali

            </a>

        </div>

    </form>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const tombol =
        document.getElementById('btnCariNasabah');

    const input =
        document.getElementById('no_rekening_cari');

    const pesan =
        document.getElementById('pesanPencarian');

    const informasi =
        document.getElementById('informasiNasabah');


    informasi.addEventListener('click', function () {

        if (dataNasabah) {

            pilihNasabahOtomatis(dataNasabah);

        }

    });


    let dataNasabah = null;


    tombol.addEventListener('click', async function () {

        const nomor =
            input.value.trim();


        pesan.textContent = '';

        informasi.style.display = 'none';

        dataNasabah = null;


        if (!nomor) {

            pesan.textContent =
                'Masukkan nomor rekening terlebih dahulu.';

            return;

        }


        tombol.disabled = true;

        tombol.textContent =
            'Mencari...';


        try {

            const url = new URL(
                '/kepala/cari-rekening',
                window.location.origin
            );


            url.searchParams.set(
                'no_rekening',
                nomor
            );


            const response = await fetch(url, {

                headers: {
                    'Accept': 'application/json'
                }

            });


            const data =
                await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Nomor rekening tidak ditemukan.'
                );

            }


            dataNasabah = data;


            pilihNasabahOtomatis(
                dataNasabah
            );


            document.getElementById(
                'infoRekening'
            ).textContent =
                data.no_rekening;


            document.getElementById(
                'infoNama'
            ).textContent =
                data.nama;


            document.getElementById(
                'infoAlamat'
            ).textContent =
                data.alamat || '-';


            document.getElementById(
                'infoJenis'
            ).textContent =
                data.jenis_tabungan || '-';


            informasi.style.display =
                'block';


            informasi.style.cursor =
                'pointer';


            informasi.style.outline =
                '2px solid transparent';


            pesan.textContent =
                'Nasabah ditemukan. Klik kotak biru untuk memilih.';


        } catch (error) {

            pesan.textContent =
                error.message;


            console.error(
                'Pencarian gagal:',
                error
            );


        } finally {

            tombol.disabled = false;

            tombol.textContent =
                '🔍 Cari Nasabah';

        }

    });


    // AUTO PILIH NASABAH (TANPA KLIK)

    function pilihNasabahOtomatis(dataNasabah) {

        document.getElementById(
            'nasabah_id'
        ).value =
            dataNasabah.nasabah_id;


        document.getElementById(
            'no_rekening'
        ).value =
            dataNasabah.no_rekening;


        const dropdownJenis =
            document.getElementById(
                'jenis_tabungan'
            );


        // cari option yang cocok
        // ignore huruf besar kecil

        let found = false;


        for (
            let option of dropdownJenis.options
        ) {

            if (
                option.value.toLowerCase() ===
                dataNasabah.jenis_tabungan.toLowerCase()
            ) {

                dropdownJenis.value =
                    option.value;

                found = true;

                break;

            }

        }


        // kalau tidak ketemu,
        // set manual

        if (!found) {

            dropdownJenis.value =
                dataNasabah.jenis_tabungan;

        }


        // isi dropdown otomatis

        dropdownJenis.value =
            dataNasabah.jenis_tabungan;


        // kasih efek terpilih

        informasi.style.backgroundColor =
            '#DCEBFA';


        informasi.style.outline =
            '2px solid #082B5C';


        pesan.textContent =
            'Nasabah otomatis dipilih. Silakan isi nominal.';

    }


    // Jika nomor rekening diubah,
    // pilihan sebelumnya dibatalkan

    input.addEventListener('input', function () {

        dataNasabah = null;


        informasi.style.display =
            'none';


        informasi.style.backgroundColor =
            '';


        informasi.style.outline =
            'none';


        document.getElementById(
            'nasabah_id'
        ).value = '';


        document.getElementById(
            'no_rekening'
        ).value = '';


        document.getElementById(
            'jenis_tabungan'
        ).value = '';


        pesan.textContent = '';

    });

});
</script>

@endsection