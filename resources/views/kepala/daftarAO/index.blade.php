
@extends('kepala.layouts.app')

@section('content')

<style>
    .ao-page {
        padding: 10px 5px;
    }

    /* Header halaman */
    .ao-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .ao-header h2 {
        margin: 0 0 8px;
        font-size: 28px;
        font-weight: 700;
        color: #082B5C;
    }

    .ao-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .ao-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Tombol utama dan kembali */
    .ao-btn {
        display: inline-block;
        padding: 11px 18px;
        border: 1px solid #082B5C;
        border-radius: 8px;
        background: #082B5C;
        color: #fff !important;
        text-decoration: none !important;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease;
        text-align: center;
    }

    .ao-btn:hover {
        background: #0D6EFD;
        border-color: #0D6EFD;
        color: #fff !important;
    }

    .ao-btn-back {
        background: #082B5C;
        color: #fff !important;
        border-color: #082B5C;
    }

    .ao-btn-back:hover {
        background: #0D6EFD;
        border-color: #0D6EFD;
        color: #fff !important;
    }

    /* Card tabel */
    .ao-card {
        background: #fff;
        border: 1px solid #E2EAF4;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(8, 43, 92, 0.07);
        overflow: hidden;
    }

    .ao-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #E2EAF4;
    }

    .ao-card-header h3 {
        margin: 0;
        color: #082B5C;
        font-size: 18px;
        font-weight: 700;
    }

    /* Tabel */
    .ao-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ao-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .ao-table th {
        background: #DCE6F2;
        color: #082B5C;
        padding: 15px 20px;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
    }

    .ao-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #E2EAF4;
        color: #475569;
        font-size: 14px;
    }

    .ao-table tbody tr:hover {
        background: #F1F5FA;
    }

    .ao-name {
        color: #082B5C;
        font-weight: 600;
    }

    .ao-badge {
        display: inline-block;
        background: #DCEBFA;
        color: #082B5C;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Tombol aksi */
    .ao-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ao-btn-edit,
    .ao-btn-delete {
        display: inline-block;
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: background .2s ease;
    }

    .ao-btn-edit {
        background: #DCEBFA;
        color: #082B5C !important;
    }

    .ao-btn-edit:hover {
        background: #C9DCF2;
    }

    .ao-btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .ao-btn-delete:hover {
        background: #fecaca;
    }

    /* Pesan notifikasi */
    .ao-alert {
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .ao-alert-success {
        background: #E8F2FF;
        color: #082B5C;
        border-left: 4px solid #0D6EFD;
    }

    .ao-alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Tampilan saat data kosong */
    .ao-empty {
        padding: 30px !important;
        text-align: center;
        color: #64748b !important;
    }

    /* Tombol kembali di bawah tabel */
    .ao-bottom-actions {
        margin-top: 20px;
        display: flex;
        justify-content: flex-start;
    }

    /* Tampilan responsif */
    @media (max-width: 600px) {
        .ao-header h2 {
            font-size: 23px;
        }

        .ao-header-actions {
            width: 100%;
        }

        .ao-header-actions .ao-btn {
            width: 100%;
        }

        .ao-bottom-actions .ao-btn {
            width: 100%;
        }
    }
</style>

<div class="ao-page">

    {{-- Header halaman --}}
    <div class="ao-header">
        <div>
            <h2>AO Dana</h2>
            <p>Kelola data Account Officer (AO) Dana Bank Bahari.</p>
        </div>

        <div class="ao-header-actions">
            <a href="{{ route('kepala.ao.create') }}" class="ao-btn">
                + Tambah AO Dana
            </a>
        </div>
    </div>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="ao-alert ao-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan kesalahan --}}
    @if($errors->any())
        <div class="ao-alert ao-alert-error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel daftar AO Dana --}}
    <div class="ao-card">

        <div class="ao-card-header">
            <h3>Daftar AO Dana</h3>
        </div>

        <div class="ao-table-wrap">
            <table class="ao-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama AO Dana</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($aoDana as $ao)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="ao-name">
                                    {{ $ao->name }}
                                </span>
                            </td>

                            <td>{{ $ao->email }}</td>

                            <td>
                                <span class="ao-badge">AO Dana</span>
                            </td>

                            <td>
                                <div class="ao-actions">
                                    <a
                                        href="{{ route('kepala.ao.edit', $ao->id) }}"
                                        class="ao-btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('kepala.ao.destroy', $ao->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun AO Dana ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="ao-btn-delete"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ao-empty">
                                Belum ada data AO Dana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Tombol kembali di bawah tabel --}}
    <div class="ao-bottom-actions">
        <a
            href="{{ route('kepala.dashboard') }}"
            class="ao-btn ao-btn-back"
        >
            Kembali
        </a>
    </div>

</div>

@endsection