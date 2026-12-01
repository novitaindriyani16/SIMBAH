@extends('kepala.layouts.app')

@section('title', 'Dashboard Kepala Bidang Bisnis')

@section('content')

<style>

/* =====================================================
   DASHBOARD
===================================================== */

.page-header {
    margin-bottom: 26px;
}

.page-header h1 {
    font-size: 30px;
    color: #222;
    margin: 0 0 7px 0;
    font-weight: 700;
}

.page-header p {
    color: #777;
    font-size: 15px;
    margin: 0;
    line-height: 1.5;
}


/* =====================================================
   STATISTIK
===================================================== */

.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 20px;
    min-height: 104px;

    box-shadow: 0 4px 15px rgba(0, 0, 0, .05);

    display: flex;
    align-items: center;
    gap: 14px;
}

.stat-icon {
    width: 50px;
    height: 50px;
    flex-shrink: 0;
    border-radius: 12px;

    background: #DCEBFA;
    color: #082B5C;

    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stat-info {
    min-width: 0;
}

.stat-info p {
    color: #777;
    font-size: 12px;
    margin: 0 0 5px 0;
}

.stat-info h2 {
    color: #082B5C;
    font-size: 21px;
    margin: 0;
    font-weight: 700;
    white-space: nowrap;
}


/* =====================================================
   DASHBOARD GRID
===================================================== */

.dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(330px, 1fr);
    gap: 20px;
    align-items: stretch;
}


/* =====================================================
   CARD
===================================================== */

.card {
    background: #fff;
    border-radius: 14px;
    padding: 24px;

    box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
}


/* =====================================================
   CARD HEADER
===================================================== */

.card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
}

.card-header h2 {
    margin: 0;
    color: #222;
    font-size: 22px;
    font-weight: 700;
}


/* =====================================================
   RINGKASAN PENCAPAIAN
===================================================== */

.achievement-card {
    min-height: 245px;
}

.achievement-value {
    color: #082B5C;
    font-size: 38px;
    font-weight: 700;
    line-height: 1;
    margin: 12px 0 7px 0;
}

.achievement-text {
    color: #333;
    font-size: 15px;
    margin: 0;
}


/* =====================================================
   QUICK MENU
===================================================== */

.quick-menu {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.quick-card {
    text-decoration: none;
    color: #333;

    border: 1px solid #E2EAF4;
    border-radius: 11px;
    padding: 15px;
    min-height: 108px;

    transition:
        border-color .2s ease,
        background .2s ease,
        transform .2s ease;
}

.quick-card:hover {
    background: #F0F6FD;
    border-color: #0D6EFD;
    transform: translateY(-2px);
}

.quick-icon {
    width: 38px;
    height: 38px;

    background: #DCEBFA;
    color: #082B5C;

    border-radius: 10px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 10px;
    font-size: 18px;
}

.quick-card h3 {
    margin: 0;
    color: #222;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.3;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 1150px) {

    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }

}

@media(max-width: 750px) {

    .page-header h1 {
        font-size: 25px;
    }

    .page-header p {
        font-size: 14px;
    }

    .stats {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .card {
        padding: 20px;
    }

    .quick-menu {
        grid-template-columns: 1fr 1fr;
    }

}

@media(max-width: 500px) {

    .quick-menu {
        grid-template-columns: 1fr;
    }

}

</style>


{{-- =====================================================
     HEADER
===================================================== --}}

<div class="page-header">

    <h1>
        Dashboard Kepala Bidang Bisnis
    </h1>

    <p>
        Selamat datang, {{ auth()->user()->name }}.
        Pantau aktivitas dan pencapaian AO Dana melalui dashboard ini.
    </p>

</div>


{{-- =====================================================
     STATISTIK
===================================================== --}}

<div class="stats">

    {{-- TOTAL AO --}}

    <div class="stat-card">

        <div class="stat-icon">
            👤
        </div>

        <div class="stat-info">

            <p>Total AO Dana</p>

            <h2>
                {{ $totalAo }}
            </h2>

        </div>

    </div>


    {{-- TOTAL TARGET --}}

    <div class="stat-card">

        <div class="stat-icon">
            🎯
        </div>

        <div class="stat-info">

            <p>Total Target</p>

            <h2>
                Rp {{ number_format($totalTarget, 0, ',', '.') }}
            </h2>

        </div>

    </div>


    {{-- TOTAL REALISASI --}}

    <div class="stat-card">

        <div class="stat-icon">
            💰
        </div>

        <div class="stat-info">

            <p>Total Realisasi</p>

            <h2>
                Rp {{ number_format($totalRealisasi, 0, ',', '.') }}
            </h2>

        </div>

    </div>


    {{-- PENCAPAIAN --}}

    <div class="stat-card">

        <div class="stat-icon">
            📈
        </div>

        <div class="stat-info">

            <p>Pencapaian</p>

            <h2>
                {{ number_format($persentase, 1) }}%
            </h2>

        </div>

    </div>

</div>


{{-- =====================================================
     BAGIAN BAWAH
===================================================== --}}

<div class="dashboard-grid">

    {{-- RINGKASAN PENCAPAIAN --}}

    <div class="card achievement-card">

        <div class="card-header">

            <h2>
                Ringkasan Pencapaian
            </h2>

            <span
                style="
                    color: #0D6EFD;
                    font-size: 12px;
                    font-weight: 600;
                    white-space: nowrap;
                "
            >
                TARGET & REALISASI
            </span>

        </div>

        <div class="achievement-value">
            {{ number_format($persentase, 1) }}%
        </div>

        <p class="achievement-text">
            Persentase pencapaian target tabungan
        </p>

    </div>


    {{-- MENU CEPAT --}}

    <div class="card">

        <div class="card-header">

            <h2>
                Menu Cepat
            </h2>

        </div>

        <div class="quick-menu">

            {{-- DATA NASABAH --}}

            <a
                href="{{ route('kepala.nasabah') }}"
                class="quick-card"
            >

                <div class="quick-icon">
                    👥
                </div>

                <h3>Data Nasabah</h3>

            </a>


            {{-- REKAP TABUNGAN --}}

            <a
                href="{{ route('kepala.rekap') }}"
                class="quick-card"
            >

                <div class="quick-icon">
                    📋
                </div>

                <h3>Rekap Tabungan</h3>

            </a>


            {{-- PEMANTAUAN AO --}}

            <a
                href="{{ route('kepala.pemantauan') }}"
                class="quick-card"
            >

                <div class="quick-icon">
                    📊
                </div>

                <h3>Pemantauan AO</h3>

            </a>

        </div>

    </div>

</div>

@endsection

