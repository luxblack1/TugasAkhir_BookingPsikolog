<?php

namespace App\Http\Controllers;

use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $psikologs = Psikolog::withCount([
            'jadwals as jadwal_tersedia_count' => function ($query) {
                $this->scopeJadwalAktif($query);
            },
        ])->take(4)->get();

        return view('home', compact('psikologs'));
    }

    public function index(Request $request): View
    {
        $spesialisasiList = Psikolog::select('spesialisasi')
            ->distinct()
            ->orderBy('spesialisasi')
            ->pluck('spesialisasi');

        $psikologs = Psikolog::withCount([
            'jadwals as jadwal_tersedia_count' => function ($query) {
                $this->scopeJadwalAktif($query);
            },
        ])
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('nama', 'like', '%' . $request->cari . '%');
            })
            ->when($request->filled('spesialisasi'), function ($query) use ($request) {
                $query->where('spesialisasi', $request->spesialisasi);
            })
            ->orderBy('nama')
            ->get();

        return view('public.psikolog.index', compact('psikologs', 'spesialisasiList'));
    }

    public function show(Psikolog $psikolog): View
    {
        $jadwals = $psikolog->jadwals()
            ->where(function ($query) {
                $this->scopeJadwalAktif($query);
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('public.psikolog.show', compact('psikolog', 'jadwals'));
    }

    private function scopeJadwalAktif($query): void
    {
        $hariIni = now()->toDateString();
        $jamSekarang = now()->format('H:i:s');

        $query->where('tersedia', true)
            ->where(function ($q) use ($hariIni, $jamSekarang) {
                $q->whereDate('tanggal', '>', $hariIni)
                    ->orWhere(function ($sub) use ($hariIni, $jamSekarang) {
                        $sub->whereDate('tanggal', '=', $hariIni)
                            ->where('jam_mulai', '>', $jamSekarang);
                    });
            });
    }
}
