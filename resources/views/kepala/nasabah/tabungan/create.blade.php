@extends('kepala.layouts.app')

@section('title', 'Tambah Tabungan')

@section('content')

<style>
.container {
    width: 60%;
    max-width: 850px;
    margin: 50px auto;
}

.box {
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(8, 43, 92, 0.08);
}

h1 {
    color: #082B5C;
    font-size: 30px;
    margin-bottom: 8px;
}

.subtitle {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 28px;
}

.nasabah-info {
    background: #F4F8FD;
    border-left: 4px solid #0D6EFD;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 28px;
    color: #082B5C;
}

label {
    font-weight: bold;
    color: #082B5C;
    display: block;
    margin-bottom: 7px;
}

input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #D6E3F3;
    border-radius: 8px;
    background: #fff;
    color: #1e293b;
    box-sizing: border-box;
    outline: none;
}

input:focus, select:focus {
    border-color: #0D6EFD;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
}

.button-group {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    font-size: 14px;
}

.btn-primary {
    background: #082B5C;
    color: white;
}

.btn-primary:hover {
    background: #0D6EFD;
}

.btn-back {
    background: #777;
    color: white;
}

.btn-back:hover {
    background: #5f5f5f;
}

#preview_rekening {
    color: #082B5C;
    background: #DCEBFA;
    border-radius: 8px;
    padding: 10px 12px;
    min-height: 20px;
    margin: 0 0 18px;
}
</style>

<div class="container">
    <div class="box">

        <h1>Tambah Tabungan</h1>
        <p class="subtitle">Tambahkan jenis tabungan baru untuk nasabah.</p>

        {{-- ERROR --}}
        @if($errors->any())
            <div style="color:red; margin-bottom: 16px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- DATA NASABAH --}}
        <div class="nasabah-info">
            <strong>Nama:</strong> {{ $nasabah->nama }} <br>
            <strong>No Rekening:</strong> {{ $nasabah->no_rekening }} <br>
            <strong>Alamat:</strong> {{ $nasabah->alamat }}
        </div>

        <form action="{{ route('kepala.nasabah.tabungan.store', $nasabah->id) }}" method="POST">
            @csrf

            <label>Jenis Tabungan</label>
            <select name="jenis_tabungan" id="jenis_tabungan" required>
                <option value="">-- Pilih --</option>
                <option value="Tabunganku">Tabunganku</option>
                <option value="Siraya">Siraya</option>
                <option value="Tabungan Simpel">Tabungan Simpel</option>
            </select>

            <label>Nomor Belakang</label>
            <input type="text" id="nomor_belakang" maxlength="4" required>

            <div id="preview_rekening" style="font-weight:bold;">-</div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
                        <a
            href="{{ route('kepala.dashboard') }}"
            class="back-button"
        >
            Kembali
        </a>
            </div>

        </form>

    </div>
</div>

<script>
const kodeTabungan = {
    "Tabunganku": "001",
    "Siraya": "002",
    "Tabungan Simpel": "003"
};

const jenis = document.getElementById('jenis_tabungan');
const belakang = document.getElementById('nomor_belakang');
const preview = document.getElementById('preview_rekening');

function updatePreview() {
    const kode = kodeTabungan[jenis.value] || "";
    preview.innerText = kode && belakang.value ? kode + belakang.value : "-";
}

jenis.addEventListener('change', updatePreview);
belakang.addEventListener('input', updatePreview);
</script>

@endsection
