@extends('kepala.layouts.app')

@section('title', 'Pemantauan AO Dana')

@section('content')

<style>

    /* =========================
       HEADER HALAMAN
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
        margin: 0 0 6px 0;
    }

    .page-header p {
        color: #777;
        font-size: 15px;
        margin: 0;
    }

    /* =========================
       TABLE CARD
    ========================= */

    .table-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        padding: 24px;
        width: 100%;
    }

    /* =========================
       JUDUL TABLE
    ========================= */

    .table-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .table-title {
        font-size: 18px;
        font-weight: bold;
        color: #24364B;
    }

    .table-subtitle {
        margin-top: 4px;
        color: #888;
        font-size: 13px;
    }

    /* =========================
       TABLE
    ========================= */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .monitoring-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
        font-family: Arial, sans-serif;
        font-size: 14px;
        background: white;
    }

    /* =========================
       HEADER TABEL
    ========================= */

    .monitoring-table thead th {
        background: #DCEBFA;
        color: #082B5C;
        padding: 18px 16px;
        text-align: left;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #D6E3F3;
    }

    .monitoring-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .monitoring-table thead th:last-child {
        border-radius: 0 8px 0 0;
    }

    /* =========================
       ISI TABEL
    ========================= */

    .monitoring-table tbody td {
        padding: 18px 16px;
        border-bottom: 1px solid #E2EAF4;
        color: #24364B;
        vertical-align: middle;
        font-size: 14px;
    }

    .monitoring-table tbody tr {
        background: #fff;
        transition: background .2s ease;
    }

    .monitoring-table tbody tr:hover {
        background: #F4F8FD;
    }

    .monitoring-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* =========================
       NAMA AO
    ========================= */

    .ao-name {
        font-weight: 600;
        color: #222;
    }

    /* =========================
       NOMINAL
    ========================= */

    .nominal {
        font-weight: 500;
        color: #333;
        white-space: nowrap;
    }

    /* =========================
       PERSENTASE
    ========================= */

    .percentage {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 70px;
        padding: 7px 12px;
        border-radius: 20px;
        background: #DCEBFA;
        color: #082B5C;
        font-size: 13px;
        font-weight: 600;
    }

    /* =========================
       DATA KOSONG
    ========================= */

    .empty-data {
        text-align: center !important;
        padding: 40px !important;
        color: #777 !important;
        font-size: 14px;
    }

    /* =========================
       TOMBOL KEMBALI
    ========================= */

    .back-wrapper {
        margin-top: 20px;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 56px;
        padding: 0 22px;
        background: #082B5C;
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-size: 15px;
        font-weight: bold;
        transition: .2s ease;
    }

    .back-button:hover {
        background: #0D6EFD;
        color: white;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media(max-width: 700px) {

        .page-header h1 {
            font-size: 24px;
        }

        .page-header p {
            font-size: 13px;
        }

        .table-card {
            padding: 18px;
        }

        .back-button {
            height: 48px;
            padding: 0 20px;
        }

    }

</style>


{{-- =====================================================
     HEADER
====================================================== --}}

<div class="page-header">

    <div class="page-icon">
        📊
    </div>

    <div>

        <h1>
            Pemantauan AO Dana
        </h1>

        <p>
            Pemantauan target dan realisasi tabungan setiap AO Dana.
        </p>

    </div>

</div>


{{-- =====================================================
     TABLE
====================================================== --}}

<div class="table-card">

    <div class="table-top">

        <div>

            <div class="table-title">
                Monitoring Target AO Dana
            </div>

            <div class="table-subtitle">
                Data target dan realisasi tabungan setiap AO Dana
            </div>

        </div>

    </div>


    <div class="table-wrapper">

        <table class="monitoring-table">

            <thead>

                <tr>

                    <th style="width: 70px;">
                        No
                    </th>

                    <th>
                        AO Dana
                    </th>

                    <th>
                        Target
                    </th>

                    <th>
                        Realisasi
                    </th>

                    <th>
                        Pencapaian
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($dataMonitoring as $data)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>


                        <td>

                            <div class="ao-name">
                                {{ $data['ao']->name }}
                            </div>

                        </td>


                        <td>

                            <span class="nominal">
                                Rp {{ number_format($data['target'], 0, ',', '.') }}
                            </span>

                        </td>


                        <td>

                            <span class="nominal">
                                Rp {{ number_format($data['realisasi'], 0, ',', '.') }}
                            </span>

                        </td>


                        <td>

                            <span class="percentage">
                                {{ number_format($data['persentase'], 1) }}%
                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="empty-data"
                        >

                            Belum ada data pemantauan AO Dana.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- =================================================
         TOMBOL KEMBALI
    ================================================== --}}

    <div class="back-wrapper">

        <a
            href="{{ route('kepala.dashboard') }}"
            class="back-button"
        >
            Kembali
        </a>

    </div>

</div>

@endsection
