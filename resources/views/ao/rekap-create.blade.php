
@extends('ao.v_layouts.app')

@section('title', 'Tambah Rekap - AO Dana')

@push('styles')
<style>
    .page-header {
        width: 88%;
        max-width: 1100px;
        margin: 35px auto 25px;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .page-icon {
        width: 60px;
        height: 60px;
        min-width: 60px;
        border-radius: 50%;
        background: #DCEBFA;
        color: #082B5C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .page-header h1 {
        font-size: 30px;
        color: #082B5C;
        margin-bottom: 6px;
    }

    .page-header p {
        color: #718096;
        font-size: 15px;
    }

    .container {
        width: 88%;
        max-width: 1100px;
        margin: 0 auto 40px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #E2EAF4;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(8, 43, 92, .06);
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #26364A;
    }

    .required {
        color: #dc2626;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid #D6E3F3;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 14px;
        outline: none;
        background: #fff;
        color: #26364A;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group input,
    .form-group select {
        height: 48px;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #0D6EFD;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .10);
    }

    .search-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-row input {
        flex: 1;
        min-width: 200px;
    }

    .btn-search {
        min-height: 48px;
        padding: 0 22px;
        border: none;
        border-radius: 8px;
        background: #082B5C;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-search:hover {
        background: #0D6EFD;
    }

    .btn-search:disabled {
        opacity: .7;
        cursor: not-allowed;
    }

    .nasabah-info {
        background: #F1F6FD;
        border-left: 5px solid #0D6EFD;
        padding: 17px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        color: #26364A;
        cursor: pointer;
        display: none;
        transition: .2s;
    }

    .nasabah-info:hover {
        background: #E5EFFC;
    }

    .nasabah-info.selected {
        background: #DCEBFA;
        outline: 2px solid #0D6EFD;
    }

    .nasabah-info p {
        line-height: 1.5;
    }

    .nasabah-info strong {
        color: #082B5C;
    }

    .nasabah-info .choose-text {
        margin-top: 10px;
        font-size: 13px;
        color: #0D6EFD;
    }

    .message {
        margin-top: 6px;
        font-size: 12px;
        color: #d62828;
    }

    .message.success {
        color: #087443;
    }

    .button-wrapper {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn {
        min-height: 45px;
        padding: 0 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background .2s;
    }

    .btn-save {
        background: #082B5C;
        color: #fff;
    }

    .btn-save:hover {
        background: #0D6EFD;
    }

    .btn-back {
        background: #E5EDF7;
        color: #082B5C;
    }

    .btn-back:hover {
        background: #D2E1F3;
    }

    @media (max-width: 700px) {
        .page-header {
            width: 92%;
            margin-top: 25px;
        }

        .page-header h1 {
            font-size: 25px;
        }

        .container {
            width: 92%;
        }

        .form-card {
            padding: 22px;
        }
    }

    @media (max-width: 550px) {
        .page-header {
            align-items: flex-start;
        }

        .page-icon {
            width: 50px;
            height: 50px;
            min-width: 50px;
            font-size: 22px;
        }

        .page-header h1 {
            font-size: 22px;
        }

        .page-header p {
            font-size: 13px;
        }

        .search-row {
            flex-direction: column;
        }

        .search-row input,
        .btn-search {
            width: 100%;
        }

        .button-wrapper {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-icon">📝</div>

    <div>
        <h1>Tambah Rekap Tabungan</h1>
        <p>Tambahkan data transaksi tabungan nasabah.</p>
    </div>
</div>

<div class="container">
    <div class="form-card">

        <form action="{{ route('ao.rekap.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="no_rek">
                    Nomor Rekening Nasabah
                    <span class="required">*</span>
                </label>

                <div class="search-row">
                    <input
                        type="text"
                        id="no_rek"
                        placeholder="Masukkan nomor rekening nasabah"
                        autocomplete="off"
                    >

                    <button
                        type="button"
                        id="btnCariNasabah"
                        class="btn-search"
                        onclick="cariNasabah()"
                    >
                        🔍 Cari Nasabah
                    </button>
                </div>

                <div id="pesanPencarian" class="message"></div>
            </div>

            <div id="informasiNasabah" class="nasabah-info">
                <p>
                    <strong>Nomor Rekening:</strong>
                    <span id="infoRekening">-</span>
                </p>

                <p style="margin-top:8px;">
                    <strong>Nama Nasabah:</strong>
                    <span id="infoNama">-</span>
                </p>

                <p style="margin-top:8px;">
                    <strong>Alamat:</strong>
                    <span id="infoAlamat">-</span>
                </p>

                <p style="margin-top:8px;">
                    <strong>Jenis Tabungan:</strong>
                    <span id="infoJenis">-</span>
                </p>

                <p class="choose-text">
                    👆 Klik bagian ini untuk memilih nasabah
                </p>
            </div>

            <input type="hidden" name="nasabah_id" id="nasabah_id">
            <input type="hidden" name="no_rekening" id="no_rekening">

            <div class="form-group">
                <label for="tanggal">
                    Tanggal <span class="required">*</span>
                </label>

                <input
                    type="date"
                    name="tanggal"
                    id="tanggal"
                    value="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis_tabungan">
                    Jenis Tabungan <span class="required">*</span>
                </label>

                <select
                    name="jenis_tabungan"
                    id="jenis_tabungan"
                    required
                >
                    <option value="">
                        -- Cari Nomor Rekening Dahulu --
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="nominal">
                    Nominal Tabungan <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="nominal"
                    id="nominal"
                    min="0"
                    placeholder="Masukkan nominal tabungan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>

                <textarea
                    name="keterangan"
                    id="keterangan"
                    placeholder="Masukkan keterangan jika diperlukan..."
                ></textarea>
            </div>

            <div class="button-wrapper">
                <button type="submit" class="btn btn-save">
                    ✓ Simpan Rekap
                </button>

                <a href="{{ url()->previous() }}" class="btn btn-back">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
function cariNasabah() {
    const noRek = document.getElementById('no_rek').value.trim();
    const pesan = document.getElementById('pesanPencarian');
    const informasi = document.getElementById('informasiNasabah');
    const tombol = document.getElementById('btnCariNasabah');

    pesan.textContent = '';
    pesan.classList.remove('success');
    informasi.style.display = 'none';
    informasi.classList.remove('selected');

    if (!noRek) {
        pesan.textContent = 'Masukkan nomor rekening terlebih dahulu.';
        return;
    }

    tombol.disabled = true;
    tombol.textContent = 'Mencari...';

    fetch("{{ url('ao/cari-nasabah') }}/" + encodeURIComponent(noRek))
        .then(response => {
            if (!response.ok) {
                throw new Error('Nomor rekening tidak ditemukan.');
            }

            return response.json();
        })
        .then(data => {
            console.log('Data nasabah:', data);

            if (data.success) {
                document.getElementById('infoRekening').textContent =
                    data.no_rekening || noRek;

                document.getElementById('infoNama').textContent =
                    data.nama || '-';

                document.getElementById('infoAlamat').textContent =
                    data.alamat || '-';

                document.getElementById('infoJenis').textContent =
                    data.jenis_tabungan || '-';

                document.getElementById('nasabah_id').value =
                    data.nasabah_id || '';

                document.getElementById('no_rekening').value =
                    data.no_rekening || noRek;

                const dropdown = document.getElementById('jenis_tabungan');
                dropdown.innerHTML = '';

                if (data.jenis_tabungan) {
                    const option = document.createElement('option');
                    option.value = data.jenis_tabungan;
                    option.textContent = data.jenis_tabungan;

                    dropdown.appendChild(option);
                    dropdown.value = data.jenis_tabungan;
                } else {
                    dropdown.innerHTML = `
                        <option value="">
                            -- Jenis Tabungan Tidak Tersedia --
                        </option>
                    `;
                }

                informasi.style.display = 'block';
                pesan.classList.add('success');
                pesan.textContent =
                    'Nasabah ditemukan. Klik kotak biru untuk memilih.';
            } else {
                pesan.textContent =
                    data.message || 'Nomor rekening tidak ditemukan.';
            }
        })
        .catch(error => {
            console.error('Pencarian nasabah gagal:', error);

            pesan.textContent =
                error.message ||
                'Terjadi kesalahan saat mencari nasabah.';
        })
        .finally(() => {
            tombol.disabled = false;
            tombol.textContent = '🔍 Cari Nasabah';
        });
}

/* Klik informasi nasabah untuk memilih */
document.getElementById('informasiNasabah').addEventListener(
    'click',
    function () {
        const nasabahId = document.getElementById('nasabah_id').value;

        if (!nasabahId) {
            return;
        }

        this.classList.add('selected');

        const pesan = document.getElementById('pesanPencarian');
        pesan.classList.add('success');
        pesan.textContent =
            'Nasabah berhasil dipilih. Silakan isi nominal tabungan.';
    }
);

/* Reset data jika nomor rekening diubah */
document.getElementById('no_rek').addEventListener('input', function () {
    document.getElementById('nasabah_id').value = '';
    document.getElementById('no_rekening').value = '';

    document.getElementById('jenis_tabungan').innerHTML = `
        <option value="">
            -- Cari Nomor Rekening Dahulu --
        </option>
    `;

    document.getElementById('informasiNasabah').style.display = 'none';
    document.getElementById('informasiNasabah').classList.remove('selected');
    document.getElementById('pesanPencarian').textContent = '';
    document.getElementById('pesanPencarian').classList.remove('success');
});
</script>
@endpush
