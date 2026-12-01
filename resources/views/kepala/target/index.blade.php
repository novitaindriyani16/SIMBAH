```php
@extends('kepala.layouts.app')

@section('title', 'Target AO Dana')

@section('content')

<style>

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

    .card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        padding: 25px;
        margin-bottom: 25px;
    }

    .card-title {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 8px;
        color: #444;
        font-size: 14px;
        font-weight: 600;
    }

    .form-group select,
    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group select:focus,
    .form-group input:focus {
        border-color: #0D6EFD;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
    }

    .btn {
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        background: #082B5C;
        color: white;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: background .2s;
    }

    .btn:hover {
        background: #0D6EFD;
    }

    .success {
        background: #DCEBFA;
        color: #082B5C;
        border: 1px solid #B8D5F5;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .error {
        background: #fdeaea;
        color: #b42318;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .error ul {
        margin: 0;
        padding-left: 20px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
        font-size: 14px;
    }

    th {
        background: #EAF2FC;
        color: #082B5C;
        padding: 15px;
        text-align: left;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #E2EAF4;
        color: #333;
    }

    tbody tr:hover {
        background: #F4F8FD;
    }

    .nominal {
        font-weight: 600;
        color: #082B5C;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
        padding: 8px 13px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        transition: background .2s;
    }

    .btn-delete:hover {
        background: #bb2d3b;
    }

    .empty {
        text-align: center;
        color: #777;
        padding: 30px;
    }

    .back-wrapper {
        margin-top: 20px;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 48px;
        padding: 0 20px;
        background: #082B5C;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: background .2s;
    }

    .back-button:hover {
        background: #0D6EFD;
        color: white;
    }

    @media(max-width: 900px) {
        .form-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .card {
            padding: 18px;
        }
    }

</style>


<div class="page-header">

    <div class="page-icon">
        🎯
    </div>

    <div>
        <h1>Target AO Dana</h1>

        <p>
            Atur target tabungan untuk setiap AO Dana.
        </p>
    </div>

</div>


@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif


@if($errors->any())
    <div class="error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="card">

    <div class="card-title">
        Atur Target AO Dana
    </div>

    <form action="{{ route('kepala.target.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>AO Dana</label>

                <select name="ao_id" required>
                    <option value="">-- Pilih AO Dana --</option>

                    @foreach($aoDana as $ao)
                        <option
                            value="{{ $ao->id }}"
                            {{ old('ao_id') == $ao->id ? 'selected' : '' }}
                        >
                            {{ $ao->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="form-group">
                <label>Bulan</label>

                <select name="bulan" required>
                    <option value="">-- Pilih Bulan --</option>

                    @for($i = 1; $i <= 12; $i++)
                        <option
                            value="{{ $i }}"
                            {{ old('bulan', now()->month) == $i ? 'selected' : '' }}
                        >
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>


            <div class="form-group">
                <label>Tahun</label>

                <input
                    type="number"
                    name="tahun"
                    value="{{ old('tahun', now()->year) }}"
                    min="2020"
                    max="2100"
                    required
                >
            </div>


            <div class="form-group">
                <label>Target</label>

                <input
                    type="number"
                    name="target"
                    value="{{ old('target') }}"
                    min="0"
                    step="0.01"
                    placeholder="Contoh: 150000000"
                    required
                >
            </div>

        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn">
                Simpan Target
            </button>
        </div>

    </form>

</div>


<div class="card">

    <div class="card-title">
        Data Target AO Dana
    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th style="width: 70px;">No</th>
                    <th>AO Dana</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Target</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($targets as $target)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $target->ao->name ?? '-' }}</td>

                        <td>
                            {{ \Carbon\Carbon::create()
                                ->month($target->bulan)
                                ->translatedFormat('F') }}
                        </td>

                        <td>{{ $target->tahun }}</td>

                        <td class="nominal">
                            Rp {{ number_format($target->target, 0, ',', '.') }}
                        </td>

                        <td>
                            <form
                                action="{{ route('kepala.target.destroy', $target->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus target ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada target AO Dana.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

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
```
