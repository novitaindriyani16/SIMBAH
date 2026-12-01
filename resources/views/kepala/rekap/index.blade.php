@extends('kepala.layouts.app')

@section('title', 'Daftar Rekap Tabungan')

@section('content')

<style>

/* =====================================================
   PAGE HEADER
===================================================== */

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
    background: #acbee7ff;
    color: #081673ff;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 27px;
    flex-shrink: 0;
}

.page-header h1 {
    font-size: 30px;
    color: #083873ff;
    margin: 0 0 6px 0;
}

.page-header p {
    color: #777;
    font-size: 15px;
    margin: 0;
}


/* =====================================================
   INFO & SUCCESS
===================================================== */

.info-box {
    background: #d0dafaff;
    border-left: 5px solid #081673ff;

    padding: 15px 18px;

    border-radius: 8px;

    color: #081c73ff;
    font-size: 13px;

    margin-bottom: 25px;
}

.success-box {
    background: #d4e0ffff;
    border-left: 5px solid #082a73ff;

    padding: 15px 18px;

    border-radius: 8px;

    color: #084573ff;
    font-size: 13px;

    margin-bottom: 20px;
}


/* =====================================================
   FILTER
===================================================== */

.filter-row {
    display: grid;

    grid-template-columns: minmax(0, 1fr) 280px;

    gap: 18px;

    margin-bottom: 25px;

    align-items: center;
}

.search-box {
    position: relative;
    width: 100%;
}

.search-box span {
    position: absolute;

    left: 15px;
    top: 13px;

    color: #75838b;

    font-size: 18px;
}

.search-box input {
    width: 100%;
    height: 48px;

    border: 1px solid #D6E3F3;
    border-radius: 8px;

    padding: 0 15px 0 42px;

    font-size: 14px;

    outline: none;

    background: white;
}

.search-box input:focus {
    border-color: #0D6EFD;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
}

.filter-select {
    width: 100%;
}

.filter-select select {
    width: 100%;
    height: 48px;

    border: 1px solid #898da7ff;
    border-radius: 8px;

    padding: 0 14px;

    font-size: 14px;

    background: white;

    outline: none;

    cursor: pointer;
}

.filter-select select:focus {
    border-color: #0D6EFD;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
}


/* =====================================================
   TABLE CARD
===================================================== */

.table-card {
    background: white;

    border-radius: 12px;

    box-shadow: 0 5px 18px rgba(0,0,0,.06);

    overflow: hidden;

    width: 100%;
}

.table-wrapper {
    width: 100%;
    overflow-x: hidden;
}


/* =====================================================
   TABLE
===================================================== */

table {
    width: 100%;

    border-collapse: collapse;

    table-layout: auto;
}

thead {
    background: #c5d1e4ff;
}

th {
    padding: 17px 15px;

    text-align: left;

    color: #161263ff;

    font-size: 13px;

    font-weight: bold;

    white-space: nowrap;
}

td {
    padding: 17px 15px;

    border-top: 1px solid #c3d0e9ff;

    font-size: 14px;

    vertical-align: middle;
}

tbody tr:hover {
    background: #F1F5FA;
}


/* =====================================================
   COLUMN
===================================================== */

.nama {
    font-weight: bold;
    color: #263238;

    white-space: nowrap;
}

.rekening {
    font-family: monospace;

    font-size: 14px;

    letter-spacing: .5px;

    white-space: nowrap;
}

.nominal {
    font-weight: bold;

    color: #081673ff;

    white-space: nowrap;
}

.tanggal {
    white-space: nowrap;
}

.keterangan {
    color: #666;

    max-width: 180px;

    word-wrap: break-word;
}


/* =====================================================
   BADGE
===================================================== */

.badge {
    display: inline-block;

    padding: 7px 12px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: bold;

    white-space: nowrap;
}

.badge-simpel {
    background: #dceeff;
    color: #1475c5;
}

.badge-siraya {
    background: #eee2ff;
    color: #7342bd;
}

.badge-tabunganku {
    background: #DCEBFA;
    color: #082B5C;
}

.badge-tambah {
    background: #EAF2FC;
    color: #082B5C;
}

.badge-takuba {
    background: #fff0d8;
    color: #b66a00;
}

.badge-default {
    background: #edf0f1;
    color: #58666d;
}


/* =====================================================
   ACTION
===================================================== */

.action-wrapper {
    display: flex;

    align-items: center;

    gap: 7px;

    white-space: nowrap;
}

.btn-edit,
.btn-delete {
    height: 38px;

    padding: 0 13px;

    border-radius: 8px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    font-size: 12px;

    font-weight: bold;

    text-decoration: none;

    border: none;

    cursor: pointer;

    white-space: nowrap;
}

.btn-edit {
    background: #f0a500;
    color: white;
}

.btn-edit:hover {
    background: #d99100;
}

.btn-delete {
    background: #d62828;
    color: white;
}

.btn-delete:hover {
    background: #b91f1f;
}


/* =====================================================
   EMPTY
===================================================== */

.empty {
    text-align: center;

    padding: 55px 20px;

    color: #777;
}


/* =====================================================
   FOOTER
===================================================== */

.table-footer {
    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 18px;

    color: #89969c;

    font-size: 13px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 1200px) {

    .filter-row {
        grid-template-columns: minmax(0, 1fr) 250px;
    }

    th,
    td {
        padding-left: 12px;
        padding-right: 12px;
    }

    th {
        font-size: 12px;
    }

    td {
        font-size: 13px;
    }

    .btn-edit,
    .btn-delete {
        padding: 0 10px;
        font-size: 11px;
    }

}


@media(max-width: 900px) {

    .filter-row {
        grid-template-columns: 1fr;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        min-width: 1000px;
    }

}


@media(max-width: 600px) {

    .page-header h1 {
        font-size: 24px;
    }

    .page-header p {
        font-size: 13px;
    }

    .page-icon {
        width: 50px;
        height: 50px;
        font-size: 23px;
    }

}

</style>


{{-- =====================================================
     HEADER
===================================================== --}}

<div class="page-header">

    <div class="page-icon">
        📋
    </div>

    <div>

        <h1>
            Daftar Rekap Tabungan
        </h1>

        <p>
            Kelola dan pantau seluruh data rekap tabungan Bank Bahari.
        </p>

    </div>

</div>


{{-- =====================================================
     SUCCESS MESSAGE
===================================================== --}}

@if(session('success'))

    <div class="success-box">

        ● &nbsp;

        {{ session('success') }}

    </div>

@endif


{{-- =====================================================
     INFO
===================================================== --}}

<div class="info-box">

    ⓘ &nbsp;

    Data yang ditampilkan merupakan seluruh rekap tabungan
    yang telah dimasukkan oleh AO Dana.

</div>


{{-- =====================================================
     FILTER
===================================================== --}}

<div class="filter-row">


    {{-- SEARCH --}}

    <div class="search-box">

        <span>
            🔍
        </span>

        <input
            type="text"
            id="searchRekap"
            placeholder="Cari nama nasabah, AO, atau nomor rekening..."
        >

    </div>


    {{-- FILTER JENIS --}}

    <div class="filter-select">

        <select id="filterJenis">

            <option value="">
                Semua Jenis Tabungan
            </option>

            <option value="Tabungan Simpel">
                Tabungan Simpel
            </option>

            <option value="Tabunganku">
                Tabunganku
            </option>

            <option value="Tabungan (Tambah)">
                Tabungan (Tambah)
            </option>

            <option value="Siraya">
                Siraya
            </option>

            <option value="Takuba">
                Takuba
            </option>

        </select>

    </div>

</div>


{{-- =====================================================
     TABLE
===================================================== --}}

<div class="table-card">

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>
                        No
                    </th>

                    <th>
                        AO Dana
                    </th>

                    <th>
                        Nasabah
                    </th>

                    <th>
                        No. Rekening
                    </th>

                    <th>
                        Tanggal
                    </th>

                    <th>
                        Jenis Tabungan
                    </th>

                    <th>
                        Nominal
                    </th>

                    <th>
                        Keterangan
                    </th>

                    <th>
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody id="rekapTable">


                @forelse($rekap as $index => $item)


                    <tr

                        data-nama="{{ strtolower($item->nasabah->nama ?? '') }}"

                        data-ao="{{ strtolower($item->ao->name ?? '') }}"

                        data-rekening="{{ strtolower($item->nasabah->no_rekening ?? '') }}"

                        data-jenis="{{ strtolower($item->jenis_tabungan ?? '') }}"

                    >


                        {{-- NO --}}

                        <td>

                            {{ $index + 1 }}

                        </td>


                        {{-- AO DANA --}}

                        <td class="nama">

                            {{ $item->ao->name ?? 'AO Dana' }}

                        </td>


                        {{-- NASABAH --}}

                        <td class="nama">

                            {{ $item->nasabah->nama ?? '-' }}

                        </td>


                        {{-- NO REKENING --}}

                        <td class="rekening">

                            {{ $item->nasabah->no_rekening ?? '-' }}

                        </td>


                        {{-- TANGGAL --}}

                        <td class="tanggal">

                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}

                        </td>


                        {{-- JENIS TABUNGAN --}}

                        <td>

                            @php

                                $badgeClass = 'badge-default';

                                if ($item->jenis_tabungan == 'Tabungan Simpel') {

                                    $badgeClass = 'badge-simpel';

                                } elseif ($item->jenis_tabungan == 'Tabunganku') {

                                    $badgeClass = 'badge-tabunganku';

                                } elseif ($item->jenis_tabungan == 'Tabungan (Tambah)') {

                                    $badgeClass = 'badge-tambah';

                                } elseif ($item->jenis_tabungan == 'Siraya') {

                                    $badgeClass = 'badge-siraya';

                                } elseif ($item->jenis_tabungan == 'Takuba') {

                                    $badgeClass = 'badge-takuba';

                                }

                            @endphp


                            <span class="badge {{ $badgeClass }}">

                                {{ $item->jenis_tabungan ?? '-' }}

                            </span>

                        </td>


                        {{-- NOMINAL --}}

                        <td class="nominal">

                            Rp {{ number_format($item->nominal, 0, ',', '.') }}

                        </td>


                        {{-- KETERANGAN --}}

                        <td class="keterangan">

                            {{ $item->keterangan ?? '-' }}

                        </td>


                        {{-- AKSI --}}

                        <td>

                            <div class="action-wrapper">


                                {{-- EDIT --}}

                                <a
                                    href="{{ route('kepala.rekap.edit', $item->id) }}"
                                    class="btn-edit"
                                >

                                    ✎ Edit

                                </a>


                                {{-- HAPUS --}}

                                <form
                                    action="{{ route('kepala.rekap.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus data rekap ini?');"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                    >

                                        🗑 Hapus

                                    </button>

                                </form>


                            </div>

                        </td>


                    </tr>


                @empty


                    <tr>

                        <td
                            colspan="9"
                            class="empty"
                        >

                            📋

                            <br><br>

                            Belum ada data rekap tabungan.

                        </td>

                    </tr>


                @endforelse


            </tbody>

        </table>

    </div>


    {{-- =================================================
         FOOTER
    ================================================== --}}

    @if($rekap->count() > 0)

        <div class="table-footer">

            <div id="jumlahData">

                Menampilkan
                {{ $rekap->count() }}
                data rekap tabungan

            </div>

        </div>

    @endif


</div>


{{-- =====================================================
     SEARCH & FILTER
===================================================== --}}

<script>

const searchInput =
    document.getElementById('searchRekap');

const filterJenis =
    document.getElementById('filterJenis');

const rows =
    document.querySelectorAll('#rekapTable tr');

const jumlahData =
    document.getElementById('jumlahData');


function filterData() {

    const search =
        searchInput.value
            .toLowerCase()
            .trim();

    const filter =
        filterJenis.value
            .toLowerCase();

    let jumlah = 0;


    rows.forEach(function(row) {

        const nama =
            row.getAttribute('data-nama');

        const ao =
            row.getAttribute('data-ao');

        const rekening =
            row.getAttribute('data-rekening');

        const jenis =
            row.getAttribute('data-jenis');


        if (!nama) {
            return;
        }


        const cocokSearch =

            nama.includes(search) ||

            ao.includes(search) ||

            rekening.includes(search);


        const cocokJenis =

            filter === '' ||

            jenis === filter;


        if (
            cocokSearch &&
            cocokJenis
        ) {

            row.style.display = '';

            jumlah++;

        } else {

            row.style.display = 'none';

        }

    });


    if (jumlahData) {

        jumlahData.textContent =
            'Menampilkan ' +
            jumlah +
            ' data rekap tabungan';

    }

}


if (searchInput) {

    searchInput.addEventListener(
        'input',
        filterData
    );

}


if (filterJenis) {

    filterJenis.addEventListener(
        'change',
        filterData
    );

}

</script>

@endsection