
@extends('ao.v_layouts.app')

@section('title', 'Target AO Dana')

@push('styles')
<style>
    .container {
        width: 90%;
        max-width: 1200px;
        margin: 40px auto;
    }

    .box {
        background: #fff;
        padding: 30px;
        border: 1px solid #E2EAF4;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(8, 43, 92, .06);
    }

    .header {
        margin-bottom: 30px;
    }

    .header h1 {
        color: #082B5C;
        margin-bottom: 8px;
        font-size: 28px;
    }

    .header p {
        color: #718096;
        margin: 0;
        line-height: 1.6;
    }

    .periode {
        display: inline-block;
        margin-top: 12px;
        padding: 8px 15px;
        background: #DCEBFA;
        color: #082B5C;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .card {
        background: #F4F8FD;
        border: 1px solid #E2EAF4;
        border-radius: 12px;
        padding: 25px;
        transition: .2s;
    }

    .card:hover {
        border-color: #B7D4FA;
        box-shadow: 0 5px 15px rgba(8, 43, 92, .06);
    }

    .card-title {
        color: #718096;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .card-value {
        color: #082B5C;
        font-size: 24px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .progress-section {
        margin-top: 10px;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .progress-title {
        color: #26364A;
        font-weight: 600;
    }

    .progress-percentage {
        color: #0D6EFD;
        font-weight: 700;
        white-space: nowrap;
    }

    .progress-bar {
        width: 100%;
        height: 18px;
        background: #E2EAF4;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: var(--progress);
        background: linear-gradient(90deg, #082B5C, #0D6EFD);
        border-radius: 20px;
        transition: width .3s ease;
    }

    .info {
        margin-top: 25px;
        padding: 16px 18px;
        background: #F1F6FD;
        border: 1px solid #D6E3F3;
        border-left: 4px solid #0D6EFD;
        border-radius: 10px;
        color: #42536A;
        font-size: 14px;
        line-height: 1.7;
    }

    .info strong {
        color: #082B5C;
    }

    .back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 30px;
        padding: 11px 18px;
        background: #082B5C;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: .2s;
    }

    .back:hover {
        background: #0D6EFD;
        color: #fff;
    }

    @media (max-width: 800px) {
        .cards {
            grid-template-columns: 1fr;
        }

        .container {
            width: 94%;
            margin: 25px auto;
        }
    }

    @media (max-width: 550px) {
        .box {
            padding: 20px;
        }

        .header h1 {
            font-size: 24px;
        }

        .card {
            padding: 20px;
        }

        .card-value {
            font-size: 22px;
        }

        .progress-header {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')

<div class="container">

    <div class="box">

        <div class="header">
            <h1>Target AO Dana</h1>

            <p>
                Pantau target dan realisasi tabungan Anda pada bulan berjalan.
            </p>

            <span class="periode">
                Periode:
                {{ \Carbon\Carbon::create()
                    ->month($bulan)
                    ->translatedFormat('F') }}
                {{ $tahun }}
            </span>
        </div>

        <div class="cards">

            <!-- TARGET -->
            <div class="card">
                <div class="card-title">
                    Target
                </div>

                <div class="card-value">
                    Rp {{ number_format($target, 0, ',', '.') }}
                </div>
            </div>

            <!-- REALISASI -->
            <div class="card">
                <div class="card-title">
                    Realisasi
                </div>

                <div class="card-value">
                    Rp {{ number_format($realisasi, 0, ',', '.') }}
                </div>
            </div>

            <!-- SISA TARGET -->
            <div class="card">
                <div class="card-title">
                    Sisa Target
                </div>

                <div class="card-value">
                    Rp {{ number_format($sisa, 0, ',', '.') }}
                </div>
            </div>

        </div>

        <!-- PROGRESS -->
        <div class="progress-section">

            <div class="progress-header">
                <div class="progress-title">
                    Pencapaian Target
                </div>

                <div class="progress-percentage">
                    {{ number_format($persentase, 1) }}%
                </div>
            </div>

            @php
                $progress = min(max($persentase, 0), 100);
            @endphp

            <div class="progress-bar">
                <div
                    class="progress-fill"
                    style="--progress: {{ $progress }}%;"
                ></div>
            </div>

        </div>

        <!-- INFORMASI -->
        @if($target == 0)

            <div class="info">
                Target untuk periode ini belum ditentukan
                oleh Kepala Bidang Bisnis.
            </div>

        @elseif($realisasi >= $target)

            <div class="info">
                Target bulan ini sudah tercapai. 🎉
            </div>

        @else

            <div class="info">
                Anda masih membutuhkan

                <strong>
                    Rp {{ number_format($sisa, 0, ',', '.') }}
                </strong>

                untuk mencapai target bulan ini.
            </div>

        @endif

        <!-- KEMBALI -->
        <a href="{{ route('ao.dashboard') }}" class="back">
            Kembali
        </a>

    </div>

</div>

@endsection
