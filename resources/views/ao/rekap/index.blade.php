
@extends('ao.v_layouts.app')

@section('title', 'Rekapan Saya - AO Dana')

@push('styles')
<style>
    /* CONTAINER */
    .rekap-container {
        width: 90%;
        max-width: 1200px;
        margin: 40px auto;
    }

    .rekap-box {
        background: #fff;
        padding: 30px;
        border: 1px solid #E2EAF4;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(8, 43, 92, 0.07);
    }

    .rekap-box h1 {
        color: #082B5C;
        margin: 0 0 10px;
        font-size: 28px;
        font-weight: 700;
    }

    .rekap-description {
        color: #64748b;
        margin-bottom: 25px;
        font-size: 14px;
        line-height: 1.6;
    }

    /* FILTER */
    .rekap-filter {
        display: grid;
        grid-template-columns: 2fr 1fr auto;
        gap: 12px;
        margin-bottom: 18px;
    }

    .rekap-filter input {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #D6E3F3;
        border-radius: 8px;
        font-size: 14px;
        color: #334155;
        background: #fff;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .rekap-filter input:focus {
        border-color: #0D6EFD;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
    }

    /* TOMBOL */
    .rekap-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 12px 20px;
        background: #082B5C;
        color: #fff !important;
        border: 1px solid #082B5C;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease;
        box-sizing: border-box;
    }

    .rekap-btn:hover {
        background: #0D6EFD;
        border-color: #0D6EFD;
        color: #fff !important;
    }

    /* RESET */
    .rekap-btn-reset {
        margin-bottom: 5px;
    }

    /* TABEL */
    .rekap-table-box {
        width: 100%;
        overflow-x: auto;
        margin-top: 22px;
        border: 1px solid #E2EAF4;
        border-radius: 10px;
    }

    .rekap-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        background: #fff;
    }

    .rekap-table thead th {
        background: #DCE6F2;
        color: #082B5C;
        padding: 15px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #D6E3F3;
    }

    .rekap-table tbody td {
        padding: 15px 16px;
        border-bottom: 1px solid #E2EAF4;
        color: #475569;
        font-size: 14px;
        vertical-align: middle;
    }

    .rekap-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rekap-table tbody tr:hover {
        background: #F1F5FA;
    }

    .rekap-table .nominal {
        color: #082B5C;
        font-weight: 700;
        white-space: nowrap;
    }

    .rekap-table .empty {
        text-align: center;
        padding: 30px 20px;
        color: #64748b;
    }

    /* TOMBOL KEMBALI */
    .rekap-bottom-actions {
        margin-top: 25px;
        display: flex;
        justify-content: flex-start;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .rekap-container {
            width: 95%;
            margin: 25px auto;
        }

        .rekap-box {
            padding: 20px;
        }

        .rekap-box h1 {
            font-size: 24px;
        }

        .rekap-filter {
            grid-template-columns: 1fr;
        }

        .rekap-filter .rekap-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .rekap-box {
            padding: 16px;
        }

        .rekap-bottom-actions .rekap-btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="rekap-container">
    <div class="rekap-box">

        {{-- HEADER --}}
        <h1>Rekapan Saya</h1>

        <p class="rekap-description">
            Cari dan lihat data tabungan nasabah yang telah Anda input.
        </p>

        {{-- FILTER PENCARIAN --}}
        <form action="{{ route('ao.rekap') }}" method="GET" class="rekap-filter">

            <input
                type="text"
                name="nama"
                placeholder="Cari nama nasabah..."
                value="{{ request('nama') }}"
            >

            <input
                type="date"
                name="tanggal"
                value="{{ request('tanggal') }}"
            >

            <button type="submit" class="rekap-btn">
                Cari
            </button>

        </form>

        {{-- RESET --}}
        <a href="{{ route('ao.rekap') }}" class="rekap-btn rekap-btn-reset">
            Reset
        </a>

        {{-- TABEL REKAPAN --}}
        <div class="rekap-table-box">
            <table class="rekap-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nasabah</th>
                        <th>Tanggal</th>
                        <th>Jenis Tabungan</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rekap as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->nasabah->nama ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $item->jenis_tabungan }}
                            </td>

                            <td class="nominal">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $item->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data rekap tabungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- TOMBOL KEMBALI --}}
        <div class="rekap-bottom-actions">
            <a href="{{ route('ao.dashboard') }}" class="rekap-btn">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection
