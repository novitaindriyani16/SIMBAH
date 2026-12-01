@extends('kepala.layouts.app')

@section('title', 'Data Nasabah')

@section('content')

<style>

/* =========================================================
   GLOBAL HALAMAN
========================================================= */

.nasabah-page {
    width: 100%;
    max-width: 100%;
}


/* =========================================================
   HEADER
========================================================= */

.nasabah-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 25px;
}

.nasabah-header-icon {
    width: 58px;
    height: 58px;
    min-width: 58px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #DCEBFA;
    border-radius: 50%;

    font-size: 27px;
}

.nasabah-header-text h1 {
    margin: 0 0 5px;

    color: #082B5C;

    font-size: 30px;
    font-weight: 700;

    line-height: 1.2;
}

.nasabah-header-text p {
    margin: 0;

    color: #737b78;

    font-size: 15px;
}


/* =========================================================
   INFO BOX
========================================================= */

.nasabah-info {
    width: 100%;

    padding: 15px 20px;

    margin-bottom: 25px;

    background: #F4F8FD;

    border-left: 5px solid #082B5C;

    border-radius: 8px;

    color: #082B5C;

    font-size: 13px;

    line-height: 1.5;

    box-sizing: border-box;
}


/* =========================================================
   SUCCESS MESSAGE
========================================================= */

.nasabah-success {
    width: 100%;

    padding: 14px 18px;

    margin-bottom: 20px;

    background: #EAF2FC;

    border: 1px solid #D6E3F3;

    border-left: 5px solid #0D6EFD;

    border-radius: 8px;

    color: #082B5C;

    font-size: 13px;

    box-sizing: border-box;
}


/* =========================================================
   FILTER AREA
========================================================= */

.nasabah-filter {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        250px
        170px;

    gap: 14px;

    width: 100%;

    margin-bottom: 22px;

    align-items: center;
}


/* =========================================================
   SEARCH
========================================================= */

.nasabah-search {
    position: relative;

    width: 100%;
}

.nasabah-search-icon {
    position: absolute;

    left: 15px;
    top: 50%;

    transform: translateY(-50%);

    font-size: 17px;

    pointer-events: none;
}

.nasabah-search input {
    width: 100%;
    height: 48px;

    padding: 0 15px 0 43px;

    border: 1px solid #D6E3F3;

    border-radius: 8px;

    background: #fff;

    color: #24364B;

    font-size: 14px;

    outline: none;

    box-sizing: border-box;

    transition: .2s;
}

.nasabah-search input:focus {
    border-color: #0D6EFD;

    box-shadow:
        0 0 0 3px rgba(13, 110, 253, .10);
}

.nasabah-search input::placeholder {
    color: #8b9290;
}


/* =========================================================
   SELECT FILTER
========================================================= */

.nasabah-filter-select {
    width: 100%;
}

.nasabah-filter-select select {
    width: 100%;
    height: 48px;

    padding: 0 13px;

    border: 1px solid #D6E3F3;

    border-radius: 8px;

    background: #fff;

    color: #24364B;

    font-size: 14px;

    outline: none;

    cursor: pointer;

    box-sizing: border-box;

    transition: .2s;
}

.nasabah-filter-select select:focus {
    border-color: #0D6EFD;

    box-shadow:
        0 0 0 3px rgba(13, 110, 253, .10);
}


/* =========================================================
   BUTTON TAMBAH NASABAH
========================================================= */

.btn-tambah-nasabah {
    width: 100%;
    height: 48px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0 15px;

    border-radius: 8px;

    background: #082B5C;

    color: #fff;

    text-decoration: none;

    font-size: 13px;
    font-weight: 700;

    white-space: nowrap;

    transition: .2s;

    box-sizing: border-box;
}

.btn-tambah-nasabah:hover {
    background: #0D6EFD;

    color: #fff;

    transform: translateY(-1px);
}


/* =========================================================
   TABLE CARD
========================================================= */

.nasabah-table-card {
    width: 100%;

    background: #fff;

    border-radius: 12px;

    box-shadow:
        0 5px 18px rgba(0, 0, 0, .06);

    overflow: hidden;

    box-sizing: border-box;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.nasabah-table-wrapper {
    width: 100%;

    overflow-x: hidden;
}


/* =========================================================
   TABLE
========================================================= */

.nasabah-table {
    width: 100%;

    border-collapse: collapse;

    border-spacing: 0;

    table-layout: fixed;
}


/* =========================================================
   HEADER TABLE
========================================================= */

.nasabah-table thead {
    background: #DCEBFA;
}

.nasabah-table th {
    padding: 16px 12px;

    color: #082B5C;

    font-size: 13px;

    font-weight: 700;

    text-align: left;

    white-space: nowrap;

    vertical-align: middle;
}


/* =========================================================
   DATA TABLE
========================================================= */

.nasabah-table td {
    padding: 15px 12px;

    border-top: 1px solid #E2EAF4;

    color: #24364B;

    font-size: 14px;

    vertical-align: middle;

    height: 62px;

    box-sizing: border-box;
}

.nasabah-table tbody tr {
    transition: background .15s;
}

.nasabah-table tbody tr:hover {
    background: #F4F8FD;
}


/* =========================================================
   LEBAR KOLOM
========================================================= */

/*
    No              = 6%
    Nama            = 17%
    No. Rekening    = 16%
    Jenis Tabungan  = 18%
    Alamat          = 17%
    Aksi             = 26%

    Total = 100%
*/

.nasabah-table th:nth-child(1),
.nasabah-table td:nth-child(1) {
    width: 6%;

    text-align: center;
}

.nasabah-table th:nth-child(2),
.nasabah-table td:nth-child(2) {
    width: 17%;
}

.nasabah-table th:nth-child(3),
.nasabah-table td:nth-child(3) {
    width: 16%;
}

.nasabah-table th:nth-child(4),
.nasabah-table td:nth-child(4) {
    width: 18%;
}

.nasabah-table th:nth-child(5),
.nasabah-table td:nth-child(5) {
    width: 17%;
}

.nasabah-table th:nth-child(6),
.nasabah-table td:nth-child(6) {
    width: 26%;
}


/* =========================================================
   NOMOR
========================================================= */

.nomor-data {
    text-align: center !important;

    color: #444;
}


/* =========================================================
   NAMA
========================================================= */

.nama-nasabah {
    display: block;

    color: #202020;

    font-weight: 600;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
}


/* =========================================================
   REKENING
========================================================= */

.nomor-rekening {
    display: block;

    color: #333;

    font-family: monospace;

    font-size: 13px;

    letter-spacing: .4px;

    white-space: nowrap;
}


/* =========================================================
   ALAMAT
========================================================= */

.alamat-nasabah {
    display: block;

    color: #555;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
}


/* =========================================================
   BADGE JENIS TABUNGAN
========================================================= */

.jenis-badge {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    max-width: 100%;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;

    line-height: 1.2;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;

    box-sizing: border-box;
}


/* SIMPEL */

.badge-simpel {
    background: #dceeff;

    color: #1475c5;
}


/* SIRAYA */

.badge-siraya {
    background: #eee2ff;

    color: #7342bd;
}


/* TABUNGANKU */

.badge-tabunganku {
    background: #DCEBFA;

    color: #082B5C;
}


/* TAMBAH */

.badge-tambah {
    background: #EAF2FC;

    color: #0D6EFD;
}


/* TAKUBA */

.badge-takuba {
    background: #fff0d8;

    color: #b66a00;
}


/* DEFAULT */

.badge-default {
    background: #edf0f1;

    color: #58666d;
}


/* =========================================================
   ACTION
========================================================= */

.aksi-wrapper {
    display: flex;

    align-items: center;

    gap: 7px;

    white-space: nowrap;
}


/* =========================================================
   BUTTON DETAIL
========================================================= */

.btn-detail-nasabah,
.btn-tabungan-nasabah {
    height: 35px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 4px;

    padding: 0 10px;

    border: 1px solid #D6E3F3;

    border-radius: 7px;

    background: #fff;

    color: #082B5C;

    text-decoration: none;

    font-size: 11px;

    white-space: nowrap;

    box-sizing: border-box;

    transition: .2s;
}

.btn-detail-nasabah:hover,
.btn-tabungan-nasabah:hover {
    background: #F4F8FD;

    border-color: #0D6EFD;

    color: #082B5C;
}


/* =========================================================
   EMPTY DATA
========================================================= */

.data-kosong {
    padding: 45px 20px !important;

    text-align: center;

    color: #777;

    font-size: 14px;
}


/* =========================================================
   FOOTER TABLE
========================================================= */

.nasabah-table-footer {
    display: grid;

    grid-template-columns: 1fr auto 1fr;

    align-items: center;

    gap: 15px;

    min-height: 68px;

    padding: 12px 18px;

    border-top: 1px solid #E2EAF4;

    background: #F4F8FD;

    box-sizing: border-box;
}


/* =========================================================
   INFO DATA
========================================================= */

.nasabah-data-info {
    color: #687774;

    font-size: 13px;

    white-space: nowrap;
}

.nasabah-data-info strong {
    color: #082B5C;
}


/* =========================================================
   PAGINATION
========================================================= */

.nasabah-pagination {
    display: flex;

    align-items: center;

    justify-content: center;

    gap: 5px;
}

.pagination-button {
    width: 36px;
    height: 36px;

    display: flex;

    align-items: center;
    justify-content: center;

    border: 1px solid #D6E3F3;

    border-radius: 7px;

    background: #fff;

    color: #082B5C;

    font-size: 13px;

    font-weight: 600;

    cursor: pointer;

    transition: .2s;
}

.pagination-button:hover:not(:disabled) {
    background: #DCEBFA;

    border-color: #0D6EFD;
}

.pagination-button.active {
    background: #082B5C;

    border-color: #082B5C;

    color: #fff;
}

.pagination-button:disabled {
    background: #F4F8FD;

    border-color: #E2EAF4;

    color: #b7c2be;

    cursor: not-allowed;
}


/* =========================================================
   DATA PER PAGE
========================================================= */

.nasabah-data-per-page {
    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 7px;

    color: #687774;

    font-size: 13px;

    white-space: nowrap;
}

.nasabah-data-per-page select {
    height: 35px;

    min-width: 55px;

    padding: 0 8px;

    border: 1px solid #D6E3F3;

    border-radius: 7px;

    background: #fff;

    color: #082B5C;

    font-size: 13px;

    outline: none;

    cursor: pointer;
}

.nasabah-data-per-page select:focus {
    border-color: #0D6EFD;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1200px) {

    .nasabah-filter {
        grid-template-columns:
            minmax(0, 1fr)
            220px
            160px;
    }

    .nasabah-table th,
    .nasabah-table td {
        padding-left: 9px;
        padding-right: 9px;
    }

    .btn-detail-nasabah,
    .btn-tabungan-nasabah {
        padding-left: 7px;
        padding-right: 7px;

        font-size: 10px;
    }

}


/* =========================================================
   LAYAR SEDANG
========================================================= */

@media (max-width: 1000px) {

    .nasabah-filter {
        grid-template-columns:
            minmax(0, 1fr)
            210px;
    }

    .btn-tambah-nasabah {
        grid-column: 1 / -1;

        width: 180px;
    }

    .nasabah-table-footer {
        grid-template-columns: 1fr auto;
    }

    .nasabah-data-per-page {
        grid-column: 1 / -1;

        justify-content: flex-end;
    }

}


/* =========================================================
   LAYAR KECIL
========================================================= */

@media (max-width: 800px) {

    .nasabah-table-wrapper {
        overflow-x: auto;
    }

    .nasabah-table {
        min-width: 850px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 550px) {

    .nasabah-header {
        gap: 12px;
    }

    .nasabah-header-icon {
        width: 50px;
        min-width: 50px;
        height: 50px;

        font-size: 23px;
    }

    .nasabah-header-text h1 {
        font-size: 25px;
    }

    .nasabah-header-text p {
        font-size: 13px;
    }

    .nasabah-filter {
        grid-template-columns: 1fr;
    }

    .btn-tambah-nasabah {
        grid-column: auto;

        width: 100%;
    }

    .nasabah-table-footer {
        display: flex;

        flex-direction: column;

        align-items: center;

        padding: 15px;
    }

    .nasabah-data-per-page {
        justify-content: center;
    }

}

</style>


{{-- =========================================================
     HALAMAN DATA NASABAH
========================================================= --}}

<div class="nasabah-page">


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="nasabah-header">

        <div class="nasabah-header-icon">
            👥
        </div>

        <div class="nasabah-header-text">

            <h1>
                Data Nasabah
            </h1>

            <p>
                Kelola data nasabah Bank Bahari.
            </p>

        </div>

    </div>


    {{-- =====================================================
         SUCCESS MESSAGE
    ====================================================== --}}

    @if(session('success'))

        <div class="nasabah-success">

            {{ session('success') }}

        </div>

    @endif


    {{-- =====================================================
         INFO
    ====================================================== --}}

    <div class="nasabah-info">

        Data nasabah yang ditampilkan adalah seluruh nasabah
        yang terdaftar di Bank Bahari.

    </div>


    {{-- =====================================================
         SEARCH & FILTER
    ====================================================== --}}

    <div class="nasabah-filter">


        {{-- SEARCH --}}

        <div class="nasabah-search">

            <span class="nasabah-search-icon">
                🔍
            </span>

            <input
                type="text"
                id="searchNasabah"
                placeholder="Cari nama nasabah atau nomor rekening..."
                autocomplete="off"
            >

        </div>


        {{-- FILTER JENIS TABUNGAN --}}

        <div class="nasabah-filter-select">

            <select id="filterTabungan">

                <option value="">
                    Semua Jenis Tabungan
                </option>

                <option value="Tabungan Simpel">
                    Tabungan Simpel
                </option>

                <option value="Siraya">
                    Siraya
                </option>

                <option value="Tabunganku">
                    Tabunganku
                </option>

                <option value="Tabungan (Tambah)">
                    Tabungan (Tambah)
                </option>

                <option value="Takuba">
                    Takuba
                </option>

            </select>

        </div>


        {{-- TAMBAH NASABAH --}}

        <a
            href="{{ route('kepala.nasabah.create') }}"
            class="btn-tambah-nasabah"
        >
            + Tambah Nasabah
        </a>

    </div>


    {{-- =====================================================
         TABLE
    ====================================================== --}}

    <div class="nasabah-table-card">

        <div class="nasabah-table-wrapper">

            <table class="nasabah-table">

                <thead>

                    <tr>

                        <th>
                            No
                        </th>

                        <th>
                            Nama Nasabah
                        </th>

                        <th>
                            No. Rekening
                        </th>

                        <th>
                            Jenis Tabungan
                        </th>

                        <th>
                            Alamat
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody id="nasabahBody">

                    @php

                        $nomor = 1;
                        $jumlahBaris = 0;

                    @endphp


                    @forelse($nasabah as $item)


                        {{-- =================================================
                             SETIAP TABUNGAN DITAMPILKAN SEBAGAI BARIS
                        ================================================== --}}

                        @foreach($item->tabungans as $tabungan)

                            @php

                                $jumlahBaris++;

                                $jenis =
                                    $tabungan->jenis_tabungan;

                                $badgeClass = match($jenis) {

                                    'Tabungan Simpel'
                                        => 'badge-simpel',

                                    'Siraya'
                                        => 'badge-siraya',

                                    'Tabunganku'
                                        => 'badge-tabunganku',

                                    'Tabungan (Tambah)'
                                        => 'badge-tambah',

                                    'Takuba'
                                        => 'badge-takuba',

                                    default
                                        => 'badge-default',

                                };

                            @endphp


                            <tr
                                class="data-row"

                                data-nama="{{ strtolower($item->nama) }}"

                                data-rekening="{{ strtolower($tabungan->no_rekening) }}"

                                data-jenis="{{ strtolower($jenis) }}"
                            >


                                {{-- NO --}}

                                <td class="nomor-data">
                                    {{ $nomor++ }}
                                </td>


                                {{-- NAMA --}}

                                <td>

                                    <span
                                        class="nama-nasabah"
                                        title="{{ $item->nama }}"
                                    >
                                        {{ $item->nama }}
                                    </span>

                                </td>


                                {{-- NOMOR REKENING --}}

                                <td>

                                    <span class="nomor-rekening">
                                        {{ $tabungan->no_rekening }}
                                    </span>

                                </td>


                                {{-- JENIS TABUNGAN --}}

                                <td>

                                    <span
                                        class="jenis-badge {{ $badgeClass }}"
                                        title="{{ $jenis }}"
                                    >
                                        {{ $jenis }}
                                    </span>

                                </td>


                                {{-- ALAMAT --}}

                                <td>

                                    <span
                                        class="alamat-nasabah"
                                        title="{{ $item->alamat }}"
                                    >
                                        {{ $item->alamat }}
                                    </span>

                                </td>


                                {{-- AKSI --}}

                                <td>

                                    <div class="aksi-wrapper">


                                        {{-- DETAIL --}}

                                        <a
                                            href="#"
                                            class="btn-detail-nasabah"
                                        >
                                            👁 Detail
                                        </a>


                                        {{-- TAMBAH TABUNGAN --}}

                                        <a
                                            href="{{ route('kepala.nasabah.tabungan.create', $item->id) }}"
                                            class="btn-tabungan-nasabah"
                                        >
                                            ✎ Tambah Tabungan
                                        </a>

                                    </div>

                                </td>


                            </tr>


                        @endforeach


                    @empty


                        <tr>

                            <td
                                colspan="6"
                                class="data-kosong"
                            >
                                Belum ada data nasabah.
                            </td>

                        </tr>


                    @endforelse


                </tbody>

            </table>

        </div>


        {{-- =====================================================
             FOOTER TABLE
        ====================================================== --}}

        @if($jumlahBaris > 0)

            <div class="nasabah-table-footer">


                {{-- INFO DATA --}}

                <div class="nasabah-data-info">

                    Menampilkan

                    <strong id="showingStart">
                        1
                    </strong>

                    -

                    <strong id="showingEnd">
                        {{ min(5, $jumlahBaris) }}
                    </strong>

                    dari

                    <strong id="totalData">
                        {{ $jumlahBaris }}
                    </strong>

                    data

                </div>


                {{-- PAGINATION --}}

                <div class="nasabah-pagination">

                    <button
                        type="button"
                        id="prevPage"
                        class="pagination-button"
                        disabled
                    >
                        ‹
                    </button>


                    <div
                        id="pageNumbers"
                        style="
                            display:flex;
                            align-items:center;
                            gap:5px;
                        "
                    >
                    </div>


                    <button
                        type="button"
                        id="nextPage"
                        class="pagination-button"
                    >
                        ›
                    </button>

                </div>


                {{-- DATA PER PAGE --}}

                <div class="nasabah-data-per-page">

                    <span>
                        Tampilkan
                    </span>

                    <select id="rowsPerPage">

                        <option value="5">
                            5
                        </option>

                        <option value="10">
                            10
                        </option>

                        <option value="15">
                            15
                        </option>

                        <option value="20">
                            20
                        </option>

                    </select>

                    <span>
                        data
                    </span>

                </div>


            </div>

        @endif


    </div>

</div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /* =====================================================
           ELEMENT
        ====================================================== */

        const searchInput =
            document.getElementById(
                'searchNasabah'
            );

        const filterSelect =
            document.getElementById(
                'filterTabungan'
            );

        const rows =
            Array.from(
                document.querySelectorAll(
                    '#nasabahBody .data-row'
                )
            );

        const prevButton =
            document.getElementById(
                'prevPage'
            );

        const nextButton =
            document.getElementById(
                'nextPage'
            );

        const pageNumbers =
            document.getElementById(
                'pageNumbers'
            );

        const rowsPerPageSelect =
            document.getElementById(
                'rowsPerPage'
            );

        const showingStart =
            document.getElementById(
                'showingStart'
            );

        const showingEnd =
            document.getElementById(
                'showingEnd'
            );

        const totalData =
            document.getElementById(
                'totalData'
            );

        /* =====================================================
           VARIABLE
        ====================================================== */

        let currentPage = 1;
        let rowsPerPage = 5;
        let filteredRows = [...rows];

        if (rowsPerPageSelect) {
            rowsPerPage =
                parseInt(
                    rowsPerPageSelect.value
                );
        }

        /* =====================================================
           FILTER DATA
        ====================================================== */

        function filterData() {

            const keyword =
                searchInput
                    ? searchInput.value
                        .toLowerCase()
                        .trim()
                    : '';

            const selectedJenis =
                filterSelect
                    ? filterSelect.value
                        .toLowerCase()
                        .trim()
                    : '';

            filteredRows =
                rows.filter(
                    function (row) {

                        const nama =
                            row.dataset.nama || '';

                        const rekening =
                            row.dataset.rekening || '';

                        const jenis =
                            row.dataset.jenis || '';

                        const cocokSearch =
                            nama.includes(keyword) ||
                            rekening.includes(keyword);

                        const cocokFilter =
                            selectedJenis === '' ||
                            jenis === selectedJenis;

                        return (
                            cocokSearch &&
                            cocokFilter
                        );

                    }
                );

            currentPage = 1;
            renderTable();

        }

        /* =====================================================
           RENDER TABLE
        ====================================================== */

        function renderTable() {

            rows.forEach(
                function (row) {
                    row.style.display = 'none';
                }
            );

            const total =
                filteredRows.length;

            if (total === 0) {

                if (showingStart) {
                    showingStart.textContent = '0';
                }

                if (showingEnd) {
                    showingEnd.textContent = '0';
                }

                if (totalData) {
                    totalData.textContent = '0';
                }

                if (pageNumbers) {
                    pageNumbers.innerHTML = '';
                }

                if (prevButton) {
                    prevButton.disabled = true;
                    prevButton.classList.add('disabled');
                }

                if (nextButton) {
                    nextButton.disabled = true;
                    nextButton.classList.add('disabled');
                }

                return;

            }

            const totalPages =
                Math.ceil(
                    total / rowsPerPage
                );

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIndex =
                (currentPage - 1) *
                rowsPerPage;

            const endIndex =
                Math.min(
                    startIndex + rowsPerPage,
                    total
                );

            for (
                let i = startIndex;
                i < endIndex;
                i++
            ) {
                filteredRows[i]
                    .style
                    .display = '';
            }

            filteredRows.forEach(
                function (row, index) {

                    const nomor =
                        row.querySelector(
                            '.nomor-data'
                        );

                    if (nomor) {
                        nomor.textContent =
                            index + 1;
                    }

                }
            );

            if (showingStart) {
                showingStart.textContent =
                    startIndex + 1;
            }

            if (showingEnd) {
                showingEnd.textContent =
                    endIndex;
            }

            if (totalData) {
                totalData.textContent =
                    total;
            }

            renderPagination(totalPages);

            if (prevButton) {
                prevButton.disabled =
                    currentPage === 1;

                prevButton.classList.toggle(
                    'disabled',
                    currentPage === 1
                );
            }

            if (nextButton) {
                nextButton.disabled =
                    currentPage === totalPages;

                nextButton.classList.toggle(
                    'disabled',
                    currentPage === totalPages
                );
            }

        }

        /* =====================================================
           PAGINATION NUMBER
        ====================================================== */

        function renderPagination(totalPages) {

            if (!pageNumbers) {
                return;
            }

            pageNumbers.innerHTML = '';

            for (
                let page = 1;
                page <= totalPages;
                page++
            ) {

                const button =
                    document.createElement(
                        'button'
                    );

                button.type = 'button';
                button.className = 'pagination-button';
                button.textContent = page;

                if (page === currentPage) {
                    button.classList.add('active');
                }

                button.addEventListener(
                    'click',
                    function () {
                        currentPage = page;
                        renderTable();
                    }
                );

                pageNumbers.appendChild(button);

            }

        }

        /* =====================================================
           PREVIOUS
        ====================================================== */

        if (prevButton) {
            prevButton.addEventListener(
                'click',
                function () {
                    if (currentPage > 1) {
                        currentPage--;
                        renderTable();
                    }
                }
            );
        }

        /* =====================================================
           NEXT
        ====================================================== */

        if (nextButton) {
            nextButton.addEventListener(
                'click',
                function () {

                    const totalPages =
                        Math.ceil(
                            filteredRows.length /
                            rowsPerPage
                        );

                    if (currentPage < totalPages) {
                        currentPage++;
                        renderTable();
                    }

                }
            );
        }

        /* =====================================================
           SEARCH
        ====================================================== */

        if (searchInput) {
            searchInput.addEventListener(
                'input',
                function () {
                    filterData();
                }
            );
        }

        /* =====================================================
           FILTER
        ====================================================== */

        if (filterSelect) {
            filterSelect.addEventListener(
                'change',
                function () {
                    filterData();
                }
            );
        }

        /* =====================================================
           JUMLAH DATA
        ====================================================== */

        if (rowsPerPageSelect) {
            rowsPerPageSelect.addEventListener(
                'change',
                function () {

                    rowsPerPage =
                        parseInt(
                            this.value
                        );

                    currentPage = 1;
                    renderTable();

                }
            );
        }

        /* =====================================================
           LOAD AWAL
        ====================================================== */

        renderTable();

    }
);

</script>

@endsection
