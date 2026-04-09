<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\KonsumsiObat;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Ambil semua obat aktif beserta status konsumsi hari ini
        $obatHariIni = Obat::where('aktif', true)
            ->with(['konsumsiHariIni'])
            ->get();

        // Hitung statistik
        $totalObat     = $obatHariIni->count();
        $sudahDiminum  = $obatHariIni->filter(fn($o) => $o->sudahDiminumHariIni())->count();
        $belumDiminum  = $totalObat - $sudahDiminum;

        return view('dashboard.index', compact(
            'obatHariIni',
            'totalObat',
            'sudahDiminum',
            'belumDiminum',
            'today'
        ));
    }

    public function tandaiMinum(Request $request, Obat $obat)
    {
        $today = Carbon::today();

        $konsumsi = KonsumsiObat::firstOrNew([
            'obat_id' => $obat->id,
            'tanggal' => $today->toDateString(),
        ]);

        $konsumsi->sudah_diminum = !$konsumsi->sudah_diminum;
        $konsumsi->waktu_minum   = $konsumsi->sudah_diminum ? now()->format('H:i:s') : null;
        $konsumsi->save();

        $status = $konsumsi->sudah_diminum ? 'ditandai sudah diminum' : 'dibatalkan';
        return redirect()->route('dashboard')->with('success', "Obat {$obat->nama_obat} berhasil {$status}!");
    }

    public function riwayat()
    {
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek   = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        // Riwayat per minggu (7 hari dari Senin)
        $riwayatMinggu = [];
        for ($i = 0; $i < 7; $i++) {
            $tanggal = $startOfWeek->copy()->addDays($i);
            $konsumsiHari = KonsumsiObat::with('obat')
                ->whereDate('tanggal', $tanggal)
                ->get();

            $riwayatMinggu[] = [
                'tanggal'  => $tanggal,
                'konsumsi' => $konsumsiHari,
                'total'    => $konsumsiHari->count(),
                'diminum'  => $konsumsiHari->where('sudah_diminum', true)->count(),
            ];
        }

        return view('dashboard.riwayat', compact('riwayatMinggu', 'startOfWeek', 'endOfWeek'));
    }
}
