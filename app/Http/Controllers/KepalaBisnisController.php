<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Nasabah;
use App\Models\NasabahTabungan;
use App\Models\RekapTabungan;
use App\Models\TargetAo;
use Illuminate\Http\Request;

class KepalaBisnisController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        // Total AO Dana
        $totalAo = User::where('role', 'ao_dana')->count();

        // Total target seluruh AO
        $totalTarget = TargetAo::sum('target');

        // Total realisasi seluruh AO
        $totalRealisasi = RekapTabungan::sum('nominal');

        // Persentase pencapaian
        if ($totalTarget > 0) {
            $persentase = ($totalRealisasi / $totalTarget) * 100;
        } else {
            $persentase = 0;
        }

        return view('kepala.dashboard', compact(
            'totalAo',
            'totalTarget',
            'totalRealisasi',
            'persentase'
        ));
    }


/*
|--------------------------------------------------------------------------
| DATA NASABAH
|--------------------------------------------------------------------------
*/

public function nasabah()
{
    $nasabah = Nasabah::with('tabungans')
        ->latest()
        ->get();

    return view('kepala.nasabah.index', compact('nasabah'));
}


public function createNasabah()
{
    return view('kepala.nasabah.create');
}


public function storeNasabah(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',

        'alamat' => 'required|string|max:500',

        'jenis_tabungan' => [
            'required',
            'string',
            'max:100',
            'in:Tabungan Simpel,Tabunganku,Tabungan (Tambah),Siraya,Takuba',
        ],

        'nomor_belakang' => [
            'required',
            'digits:4',
        ],
    ], [
        'nama.required' => 'Nama nasabah wajib diisi.',

        'alamat.required' => 'Alamat nasabah wajib diisi.',

        'jenis_tabungan.required' =>
            'Jenis tabungan wajib dipilih.',

        'jenis_tabungan.in' =>
            'Jenis tabungan tidak valid.',

        'nomor_belakang.required' =>
            'Angka belakang nomor rekening wajib diisi.',

        'nomor_belakang.digits' =>
            'Angka belakang nomor rekening harus 4 digit.',
    ]);


    /*
    |--------------------------------------------------------------------------
    | KODE AWALAN REKENING
    |--------------------------------------------------------------------------
    */

    $prefixRekening = [

        'Tabunganku' => '001',

        'Siraya' => '002',

        'Tabungan Simpel' => '003',

        'Tabungan (Tambah)' => '004',

        'Takuba' => '005',

    ];


    $prefix =
        $prefixRekening[$request->jenis_tabungan];


    /*
    |--------------------------------------------------------------------------
    | GABUNGKAN AWALAN + ANGKA BELAKANG
    |--------------------------------------------------------------------------
    */

    $noRekening =
        $prefix . $request->nomor_belakang;


    /*
    |--------------------------------------------------------------------------
    | CEK NOMOR REKENING
    |--------------------------------------------------------------------------
    */

    $sudahAdaDiNasabah =
        Nasabah::where(
            'no_rekening',
            $noRekening
        )->exists();


    $sudahAdaDiTabungan =
        NasabahTabungan::where(
            'no_rekening',
            $noRekening
        )->exists();


    if ($sudahAdaDiNasabah || $sudahAdaDiTabungan) {

        return back()
            ->withInput()
            ->with(
                'error',
                'Nomor rekening ' .
                $noRekening .
                ' sudah terdaftar. Silakan gunakan angka belakang yang lain.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA NASABAH
    |--------------------------------------------------------------------------
    */

    $nasabah = Nasabah::create([

        'nama' =>
            $request->nama,

        'no_rekening' =>
            $noRekening,

        'alamat' =>
            $request->alamat,

        'jenis_tabungan' =>
            $request->jenis_tabungan,

    ]);


    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA TABUNGAN
    |--------------------------------------------------------------------------
    */

    NasabahTabungan::create([

        'nasabah_id' =>
            $nasabah->id,

        'no_rekening' =>
            $noRekening,

        'jenis_tabungan' =>
            $request->jenis_tabungan,

    ]);


    /*
    |--------------------------------------------------------------------------
    | KEMBALI KE DATA NASABAH
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('kepala.nasabah')
        ->with(
            'success',
            'Nasabah berhasil ditambahkan dengan nomor rekening ' .
            $noRekening . '.'
        );
}

/*
|--------------------------------------------------------------------------
| TAMBAH TABUNGAN NASABAH
|--------------------------------------------------------------------------
*/

public function createTabungan($id)
{
    $nasabah = Nasabah::findOrFail($id);

    return view(
        'kepala.nasabah.tabungan.create',
        compact('nasabah')
    );
}


public function storeTabungan(Request $request, $id)
{
    $nasabah = Nasabah::findOrFail($id);

    /*
    |--------------------------------------------------------------------------
    | KODE JENIS TABUNGAN
    |--------------------------------------------------------------------------
    */

    $kodeTabungan = [

        'Tabunganku' => '001',

        'Siraya' => '002',

        'Tabungan Simpel' => '003',

        'Tabungan (Tambah)' => '004',

        'Takuba' => '005',

    ];


    /*
    |--------------------------------------------------------------------------
    | VALIDASI
    |--------------------------------------------------------------------------
    */

    $request->validate([

        'jenis_tabungan' => [
            'required',
            'string',
            'in:Tabunganku,Siraya,Tabungan Simpel,Tabungan (Tambah),Takuba',
        ],

        'nomor_belakang' => [
            'required',
            'digits:4',
        ],

    ], [

        'jenis_tabungan.required' =>
            'Jenis tabungan wajib dipilih.',

        'jenis_tabungan.in' =>
            'Jenis tabungan tidak valid.',

        'nomor_belakang.required' =>
            'Nomor belakang rekening wajib diisi.',

        'nomor_belakang.digits' =>
            'Nomor belakang rekening harus terdiri dari 4 angka.',

    ]);


    /*
    |--------------------------------------------------------------------------
    | BUAT NOMOR REKENING
    |--------------------------------------------------------------------------
    */

    $kode = $kodeTabungan[$request->jenis_tabungan];

    $noRekening = $kode . $request->nomor_belakang;


    /*
    |--------------------------------------------------------------------------
    | CEK NOMOR REKENING
    |--------------------------------------------------------------------------
    */

    $sudahAdaDiNasabah = Nasabah::where(
        'no_rekening',
        $noRekening
    )->exists();


    $sudahAdaDiTabungan = NasabahTabungan::where(
        'no_rekening',
        $noRekening
    )->exists();


    if ($sudahAdaDiNasabah || $sudahAdaDiTabungan) {

        return back()
            ->withInput()
            ->withErrors([

                'nomor_belakang' =>
                    'Nomor rekening ' .
                    $noRekening .
                    ' sudah digunakan. Silakan gunakan nomor belakang yang lain.',

            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN TABUNGAN
    |--------------------------------------------------------------------------
    */

    NasabahTabungan::create([

        'nasabah_id' =>
            $nasabah->id,

        'no_rekening' =>
            $noRekening,

        'jenis_tabungan' =>
            $request->jenis_tabungan,

    ]);


    /*
    |--------------------------------------------------------------------------
    | KEMBALI KE DATA NASABAH
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('kepala.nasabah')
        ->with(
            'success',
            'Tabungan ' .
            $request->jenis_tabungan .
            ' berhasil ditambahkan untuk nasabah ' .
            $nasabah->nama .
            ' dengan nomor rekening ' .
            $noRekening .
            '.'
        );
}

/*
|--------------------------------------------------------------------------
| TAMBAH REKAP TABUNGAN
|--------------------------------------------------------------------------
*/


public function cariRekening(Request $request)
{
    $nomorRekening = trim($request->query('no_rekening', ''));

    if ($nomorRekening === '') {
        return response()->json([
            'message' => 'Masukkan nomor rekening terlebih dahulu.'
        ], 422);
    }

    // Cari rekening pada tabel nasabah_tabungans
    $tabungan = NasabahTabungan::where(
        'no_rekening',
        $nomorRekening
    )->first();

    if ($tabungan) {
        $nasabah = Nasabah::find($tabungan->nasabah_id);
        $jenisTabungan = $tabungan->jenis_tabungan;
    } else {
        // Cadangan untuk rekening yang tersimpan di tabel nasabah
        $nasabah = Nasabah::where(
            'no_rekening',
            $nomorRekening
        )->first();

        $jenisTabungan = $nasabah
            ? $nasabah->jenis_tabungan
            : null;
    }

    if (!$nasabah) {
        return response()->json([
            'message' => 'Nomor rekening tidak ditemukan.'
        ], 404);
    }

    return response()->json([
        'nasabah_id' => $nasabah->id,
        'nama' => $nasabah->nama,
        'alamat' => $nasabah->alamat,
        'no_rekening' => $nomorRekening,
        'jenis_tabungan' => $jenisTabungan,
    ]);
}

public function createRekap()
{
    $nasabah = Nasabah::with('tabungans')
        ->orderBy('nama')
        ->get();

    return view(
        'kepala.rekap.create',
        compact('nasabah')
    );
}


public function storeRekap(Request $request)
{
    $request->validate([
        'nasabah_id' => 'required|exists:nasabahs,id',
        'tanggal' => 'required|date',
        'jenis_tabungan' => 'required|string',
        'nominal' => 'required|numeric|min:0',
        'keterangan' => 'nullable|string|max:500',
    ], [
        'nasabah_id.required' =>
            'Nasabah wajib dipilih.',

        'nasabah_id.exists' =>
            'Nasabah tidak ditemukan.',

        'tanggal.required' =>
            'Tanggal wajib diisi.',

        'tanggal.date' =>
            'Format tanggal tidak valid.',

        'jenis_tabungan.required' =>
            'Jenis tabungan wajib dipilih.',

        'nominal.required' =>
            'Nominal wajib diisi.',

        'nominal.numeric' =>
            'Nominal harus berupa angka.',

        'nominal.min' =>
            'Nominal tidak boleh kurang dari 0.',
    ]);


    /*
    |--------------------------------------------------------------------------
    | SIMPAN REKAP
    |--------------------------------------------------------------------------
    */

    RekapTabungan::create([

        'ao_id' => auth()->id(),

        'nasabah_id' =>
            $request->nasabah_id,

        'tanggal' =>
            $request->tanggal,

        'jenis_tabungan' =>
            $request->jenis_tabungan,

        'nominal' =>
            $request->nominal,

        'keterangan' =>
            $request->keterangan,

    ]);


    return redirect()
        ->route('kepala.rekap')
        ->with(
            'success',
            'Rekap tabungan berhasil ditambahkan.'
        );
}

    /*
    |--------------------------------------------------------------------------
    | REKAP TABUNGAN
    |--------------------------------------------------------------------------
    */

    public function rekap()
    {
        $rekap = RekapTabungan::with(['nasabah', 'ao'])
            ->latest()
            ->get();

        return view('kepala.rekap.index', compact('rekap'));
    }


    public function editRekap($id)
    {
        $rekap = RekapTabungan::findOrFail($id);

        $nasabah = Nasabah::all();

        return view('kepala.rekap.edit', compact(
            'rekap',
            'nasabah'
        ));
    }


    public function updateRekap(Request $request, $id)
    {
        $request->validate([
            'nasabah_id' => 'required',
            'tanggal' => 'required|date',
            'jenis_tabungan' => 'required',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $rekap = RekapTabungan::findOrFail($id);

        $rekap->update([
            'nasabah_id' => $request->nasabah_id,
            'tanggal' => $request->tanggal,
            'jenis_tabungan' => $request->jenis_tabungan,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('kepala.rekap')
            ->with('success', 'Data rekap berhasil diperbarui.');
    }


    public function destroyRekap($id)
    {
        $rekap = RekapTabungan::findOrFail($id);

        $rekap->delete();

        return redirect()
            ->route('kepala.rekap')
            ->with('success', 'Data rekap berhasil dihapus.');
    }


    /*
    |--------------------------------------------------------------------------
    | PEMANTAUAN AO DANA
    |--------------------------------------------------------------------------
    */

    public function monitoring()
    {
        $aoDana = User::where('role', 'ao_dana')->get();

        $dataMonitoring = [];

        foreach ($aoDana as $ao) {

            // Target AO
            $target = TargetAo::where('ao_id', $ao->id)
                ->sum('target');

            // Realisasi AO
            $realisasi = RekapTabungan::where('ao_id', $ao->id)
                ->sum('nominal');

            // Persentase
            if ($target > 0) {
                $persentase = ($realisasi / $target) * 100;
            } else {
                $persentase = 0;
            }

            $dataMonitoring[] = [
                'ao' => $ao,
                'target' => $target,
                'realisasi' => $realisasi,
                'persentase' => $persentase,
            ];
        }

        return view(
            'kepala.pemantauan.index',
            compact('dataMonitoring')
        );
    }

    public function target()
    {
        $aoDana = User::where('role', 'ao_dana')
            ->orderBy('name')
            ->get();

        $targets = TargetAo::with('ao')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('kepala.target.index', compact(
            'aoDana',
            'targets'
        ));
    }

    public function storeTarget(Request $request)
    {
        $request->validate([
            'ao_id' => 'required|exists:users,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'target' => 'required|numeric|min:0',
        ]);

        TargetAo::updateOrCreate(
            [
                'ao_id' => $request->ao_id,
                'bulan' => $request->bulan,
                'tahun' => $request->tahun,
            ],
            [
                'target' => $request->target,
            ]
        );

        return redirect()
            ->route('kepala.target')
            ->with('success', 'Target AO Dana berhasil disimpan.');
    }

    public function destroyTarget($id)
    {
        $target = TargetAo::findOrFail($id);

        $target->delete();

        return redirect()
            ->route('kepala.target')
            ->with('success', 'Target AO Dana berhasil dihapus.');
    }
}