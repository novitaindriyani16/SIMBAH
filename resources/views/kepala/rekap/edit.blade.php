```blade
@extends('kepala.layouts.app')

@section('title', 'Edit Rekap Tabungan')

@section('content')

<style>
    .edit-rekap-page {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        padding: 10px 0 30px;
    }

    .edit-rekap-header {
        margin-bottom: 25px;
    }

    .edit-rekap-header h1 {
        color: #082B5C;
        font-size: 28px;
        margin: 0 0 8px;
    }

    .edit-rekap-header p {
        color: #64748B;
        font-size: 14px;
        margin: 0;
    }

    .edit-rekap-card {
        background: #FFFFFF;
        padding: 30px;
        border: 1px solid #E2EAF4;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(8, 43, 92, 0.06);
    }

    .edit-rekap-card h2 {
        color: #082B5C;
        font-size: 19px;
        margin: 0 0 25px;
        padding-bottom: 16px;
        border-bottom: 1px solid #E2EAF4;
    }

    .edit-rekap-form label {
        display: block;
        margin-bottom: 8px;
        color: #24364B;
        font-weight: 600;
        font-size: 14px;
    }

    .edit-rekap-form input,
    .edit-rekap-form select,
    .edit-rekap-form textarea {
        display: block;
        width: 100%;
        padding: 12px 14px;
        margin-bottom: 20px;
        border: 1px solid #D6E3F3;
        border-radius: 8px;
        background: #FFFFFF;
        color: #24364B;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .edit-rekap-form input:focus,
    .edit-rekap-form select:focus,
    .edit-rekap-form textarea:focus {
        border-color: #0D6EFD;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
    }

    .edit-rekap-form textarea {
        min-height: 110px;
        resize: vertical;
    }

    .edit-rekap-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }

    .edit-rekap-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        background: #082B5C;
        color: #FFFFFF;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .edit-rekap-btn:hover {
        background: #0D6EFD;
        color: #FFFFFF;
    }

    .edit-rekap-btn.back {
        background: #64748B;
    }

    .edit-rekap-btn.back:hover {
        background: #475569;
    }

    @media (max-width: 600px) {
        .edit-rekap-card {
            padding: 20px;
        }

        .edit-rekap-header h1 {
            font-size: 24px;
        }

        .edit-rekap-actions {
            flex-direction: column;
        }

        .edit-rekap-btn {
            width: 100%;
        }
    }
</style>

<div class="edit-rekap-page">

    <div class="edit-rekap-header">
        <h1>Edit Rekap Tabungan</h1>
        <p>Perbarui informasi rekap tabungan nasabah Bank Bahari.</p>
    </div>

    <div class="edit-rekap-card">

        <h2>Formulir Edit Rekap</h2>

        <form
            action="{{ route('kepala.rekap.update', $rekap->id) }}"
            method="POST"
            class="edit-rekap-form"
        >
            @csrf
            @method('PUT')

            <label for="nasabah_id">Nasabah</label>
            <select name="nasabah_id" id="nasabah_id" required>
                <option value="">-- Pilih Nasabah --</option>

                @foreach($nasabah as $item)
                    <option
                        value="{{ $item->id }}"
                        {{ $rekap->nasabah_id == $item->id ? 'selected' : '' }}
                    >
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>

            <label for="tanggal">Tanggal</label>
            <input
                type="date"
                name="tanggal"
                id="tanggal"
                value="{{ $rekap->tanggal }}"
                required
            >

            <label for="jenis_tabungan">Jenis Tabungan</label>
            <select
                name="jenis_tabungan"
                id="jenis_tabungan"
                required
            >
                <option value="">-- Pilih Jenis Tabungan --</option>

                <option
                    value="Tabungan"
                    {{ $rekap->jenis_tabungan == 'Tabungan' ? 'selected' : '' }}
                >
                    Tabungan
                </option>

                <option
                    value="Deposito"
                    {{ $rekap->jenis_tabungan == 'Deposito' ? 'selected' : '' }}
                >
                    Deposito
                </option>
            </select>

            <label for="nominal">Nominal (Rp)</label>
            <input
                type="number"
                name="nominal"
                id="nominal"
                value="{{ $rekap->nominal }}"
                min="0"
                required
            >

            <label for="keterangan">Keterangan</label>
            <textarea
                name="keterangan"
                id="keterangan"
            >{{ $rekap->keterangan }}</textarea>

            <div class="edit-rekap-actions">
                <button type="submit" class="edit-rekap-btn">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('kepala.rekap') }}"
                    class="edit-rekap-btn back"
                >
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
```
