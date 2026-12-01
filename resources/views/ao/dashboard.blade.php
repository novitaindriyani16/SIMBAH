
@extends('ao.v_layouts.app')

@section('title', 'Dashboard AO Dana - Bank Bahari')

@push('styles')
<style>
    .container {
        width: 88%;
        max-width: 1250px;
        margin: 35px auto 50px;
    }

    
    .welcome {
        background: #082B5C;
        color: #fff;
        padding: 32px;
        border-radius: 18px;
        margin-bottom: 28px;
        box-shadow: 0 8px 22px rgba(8, 43, 92, 0.16);
    }


    .welcome h1 {
        font-size: 28px;
        margin: 0 0 12px;
        font-weight: 700;
    }

    .welcome p {
        margin: 0;
        font-size: 15px;
        line-height: 1.7;
        opacity: 0.95;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #E2EAF4;
        border-radius: 15px;
        padding: 23px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 4px 14px rgba(8, 43, 92, 0.04);
        transition: 0.25s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(8, 43, 92, 0.09);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        min-width: 55px;
        border-radius: 13px;
        background: #DCEBFA;
        color: #082B5C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-info h3 {
        color: #082B5C;
        font-size: 25px;
        margin: 0 0 5px;
        font-weight: 700;
    }

    .stat-info p {
        color: #718096;
        font-size: 13px;
        margin: 0;
    }

    .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .section-title h2 {
        color: #082B5C;
        font-size: 21px;
        margin: 0;
        font-weight: 700;
    }

    .menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .menu-card {
        display: flex;
        align-items: center;
        gap: 18px;
        background: #fff;
        border: 1px solid #E2EAF4;
        border-radius: 15px;
        padding: 23px;
        text-decoration: none;
        transition: 0.25s;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        border-color: #0D6EFD;
        box-shadow: 0 8px 22px rgba(13, 110, 253, 0.10);
    }

    .menu-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 14px;
        background: #DCEBFA;
        color: #082B5C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .menu-content {
        flex: 1;
    }

    .menu-content h3 {
        color: #082B5C;
        font-size: 17px;
        margin: 0 0 7px;
        font-weight: 700;
    }

    .menu-content p {
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .arrow {
        color: #0D6EFD;
        font-size: 24px;
        font-weight: 700;
    }

    .history-card {
        background: #fff;
        border: 1px solid #E2EAF4;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 14px rgba(8, 43, 92, 0.04);
        overflow: hidden;
    }

    .history-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
        min-width: 650px;
    }

    .history-table th {
        background: #082B5C;
        color: #fff;
        padding: 14px 15px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .history-table th:first-child {
        border-radius: 8px 0 0 0;
    }

    .history-table th:last-child {
        border-radius: 0 8px 0 0;
    }

    .history-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #E2EAF4;
        color: #374151;
        font-size: 13px;
        vertical-align: middle;
    }

    .history-table tbody tr:hover {
        background: #F1F5FA;
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #DCEBFA;
        color: #082B5C;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .nominal {
        color: #082B5C;
        font-weight: 700;
        white-space: nowrap;
    }

    .btn-link {
        display: inline-block;
        background: #082B5C;
        color: #fff;
        padding: 9px 15px;
        border-radius: 8px;
        font-size: 13px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-link:hover {
        background: #0D6EFD;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        color: #718096;
        padding: 30px 15px !important;
    }

    @media (max-width: 900px) {
        .container {
            width: 94%;
        }

        .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .menu {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .container {
            width: 94%;
            margin: 20px auto 35px;
        }

        .welcome {
            padding: 24px 20px;
        }

        .welcome h1 {
            font-size: 22px;
        }

        .stats {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .stat-card {
            padding: 18px;
        }

        .menu-card {
            padding: 18px;
            gap: 13px;
        }

        .menu-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            font-size: 21px;
        }

        .history-card {
            padding: 18px 13px;
        }

        .section-title h2 {
            font-size: 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="container">

    <div class="welcome">
        <h1>Selamat Datang, {{ auth()->user()->name }} 👋</h1>
        <p>
            Selamat datang di Sistem Informasi Rekap Tabungan Bank Bahari.
            Kelola dan pantau pencatatan tabungan nasabah dengan mudah melalui
            dashboard AO Dana.
        </p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <h3>{{ $rekap->count() }}</h3>
                <p>Total Rekap Tabungan</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <h3>{{ $rekap->pluck('nasabah_id')->unique()->count() }}</h3>
                <p>Nasabah Tercatat</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <h3>Rp {{ number_format($rekap->sum('nominal'), 0, ',', '.') }}</h3>
                <p>Total Nominal Tabungan</p>
            </div>
        </div>

    </div>

    <div class="section-title">
        <h2>Menu Utama</h2>
    </div>

    <div class="menu">

        <a href="{{ route('ao.rekap.create') }}" class="menu-card">
            <div class="menu-icon">➕</div>
            <div class="menu-content">
                <h3>Rekap Tabungan</h3>
                <p>Input data rekap tabungan nasabah yang telah dikumpulkan.</p>
            </div>
            <div class="arrow">›</div>
        </a>

        <a href="{{ route('ao.rekap') }}" class="menu-card">
            <div class="menu-icon">📑</div>
            <div class="menu-content">
                <h3>Lihat Rekapan</h3>
                <p>Lihat daftar rekap tabungan yang sudah dicatat.</p>
            </div>
            <div class="arrow">›</div>
        </a>

        <a href="{{ route('ao.target') }}" class="menu-card">
            <div class="menu-icon">🎯</div>
            <div class="menu-content">
                <h3>Target Tabungan</h3>
                <p>Lihat informasi target tabungan AO Dana.</p>
            </div>
            <div class="arrow">›</div>
        </a>

    </div>

    <div class="history-card">

        <div class="section-title">
            <h2>Riwayat Rekap Terbaru</h2>

            <a href="{{ route('ao.rekap') }}" class="btn-link">
                Lihat Semua
            </a>
        </div>

        <div class="history-table-wrapper">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Nasabah</th>
                        <th>Tanggal</th>
                        <th>Jenis Tabungan</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rekap->take(5) as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->nasabah->nama ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>
                                <span class="badge">
                                    {{ $item->jenis_tabungan ?? '-' }}
                                </span>
                            </td>

                            <td class="nominal">
                                Rp {{ number_format($item->nominal ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $item->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada data rekap tabungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
