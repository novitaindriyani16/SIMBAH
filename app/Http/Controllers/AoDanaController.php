<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\RekapTabungan;
use App\Models\TargetAo;
use Illuminate\Http\Request;

class AoDanaController extends Controller
{
    public function dashboard()
    {
        $rekap = RekapTabungan::with('nasabah')
            ->where('ao_id', auth()->id())
            ->latest()
            ->get();

        return view('ao.dashboard', compact('rekap'));
    }

    public function createRekap()
    {
        $nasabah = Nasabah::orderBy('nama')->get();

        return view('ao.rekap-create', compact('nasabah'));
    }

    public function storeRekap(Request $request)
    {
        $request->validate([
            'nasabah_id' => 'required|exists:nasabahs,id',
            'tanggal' => 'required|date',
            'jenis_tabungan' => 'required|string|max:100',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        RekapTabungan::create([
            'nasabah_id' => $request->nasabah_id,
            'ao_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'jenis_tabungan' => $request->jenis_tabungan,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('ao.dashboard')
            ->with('success', 'Rekap tabungan berhasil ditambahkan.');
    }


    public function cariNasabah($no_rek)
    {
        $nasabah = Nasabah::where('no_rekening', $no_rek)->first();

        if (!$nasabah) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor rekening tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'nasabah_id' => $nasabah->id,
            'no_rekening' => $nasabah->no_rekening,
            'nama' => $nasabah->nama,
            'alamat' => $nasabah->alamat,
            'jenis_tabungan' => $nasabah->jenis_tabungan,
        ]);
    }

    public function rekap(Request $request)
    {
        $query = RekapTabungan::with('nasabah')
            ->where('ao_id', auth()->id());

        // Pencarian nama nasabah
        if ($request->filled('nama')) {
            $query->whereHas('nasabah', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama . '%');
            });
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal sampai
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $rekap = $query
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('ao.rekap.index', compact('rekap'));
    }

    public function target()
    {
        $aoId = auth()->id();

        $bulan = now()->month;
        $tahun = now()->year;

        // Target AO pada bulan berjalan
        $targetData = TargetAo::where('ao_id', $aoId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        $target = $targetData ? $targetData->target : 0;

        // Realisasi AO pada bulan berjalan
        $realisasi = RekapTabungan::where('ao_id', $aoId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('nominal');

        // Sisa target
        $sisa = max($target - $realisasi, 0);

        // Persentase pencapaian
        if ($target > 0) {
            $persentase = ($realisasi / $target) * 100;
        } else {
            $persentase = 0;
        }

        return view('ao.target', compact(
            'target',
            'realisasi',
            'sisa',
            'persentase',
            'bulan',
            'tahun'
        ));
    }
}