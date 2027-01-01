<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Psikolog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $psikologs = Psikolog::orderBy('nama')->get();

        $jadwals = Jadwal::with('psikolog')
            ->when($request->filled('psikolog_id'), function ($query) use ($request) {
                $query->where('psikolog_id', $request->psikolog_id);
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.jadwal.index', compact('jadwals', 'psikologs'));
    }

    public function create(): View
    {
        $psikologs = Psikolog::orderBy('nama')->get();

        return view('admin.jadwal.create', compact('psikologs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateJadwal($request);

        Jadwal::create([
            'psikolog_id' => $validated['psikolog_id'],
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'mode' => $validated['mode'],
            'tersedia' => $request->boolean('tersedia', true),
        ]);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal psikolog berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal): View
    {
        $psikologs = Psikolog::orderBy('nama')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'psikologs'));
    }

    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $validated = $this->validateJadwal($request, $jadwal->id);

        $jadwal->update([
            'psikolog_id' => $validated['psikolog_id'],
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'mode' => $validated['mode'],
            'tersedia' => $request->boolean('tersedia'),
        ]);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal psikolog berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $adaBookingAktif = $jadwal->bookings()
            ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'dikonfirmasi'])
            ->exists();

        if ($adaBookingAktif) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena masih memiliki booking aktif.');
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal psikolog berhasil dihapus.');
    }

    private function validateJadwal(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'psikolog_id' => ['required', 'exists:psikolog,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'mode' => ['required', 'in:online,offline'],
        ], [
            'psikolog_id.required' => 'Psikolog wajib dipilih.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal jadwal tidak boleh di masa lalu.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
            'mode.required' => 'Mode konseling wajib dipilih.',
        ]);

        $waktuMulai = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_mulai']);
        if ($waktuMulai->lessThanOrEqualTo(now())) {
            back()->withErrors(['jam_mulai' => 'Jam mulai sudah terlewat.'])->withInput()->throwResponse();
        }

        $bentrok = Jadwal::where('psikolog_id', $validated['psikolog_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('jam_mulai', '<', $validated['jam_selesai'])
            ->where('jam_selesai', '>', $validated['jam_mulai'])
            ->exists();

        if ($bentrok) {
            back()->withErrors([
                'jam_mulai' => 'Jadwal bertabrakan dengan jadwal psikolog lain pada tanggal yang sama.',
            ])->withInput()->throwResponse();
        }

        return $validated;
    }
}
