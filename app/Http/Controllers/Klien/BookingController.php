<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with('jadwal.psikolog')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('klien.booking.index', compact('bookings'));
    }

    public function create(Jadwal $jadwal): View|RedirectResponse
    {
        $jadwal->load('psikolog');

        if (! $this->jadwalBisaDibooking($jadwal)) {
            return redirect()->route('psikolog.show', $jadwal->psikolog_id)
                ->with('error', 'Jadwal ini sudah tidak tersedia atau waktunya telah lewat.');
        }

        return view('klien.booking.create', compact('jadwal'));
    }

    public function store(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $validated = $request->validate([
            'keluhan' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'keluhan.required' => 'Keluhan atau topik konseling wajib diisi.',
            'keluhan.min' => 'Tuliskan keluhan minimal 10 karakter agar psikolog dapat memahami konteks Anda.',
            'keluhan.max' => 'Keluhan maksimal 2000 karakter.',
        ]);

        $booking = DB::transaction(function () use ($jadwal, $validated) {
            $lockedJadwal = Jadwal::whereKey($jadwal->id)->lockForUpdate()->first();

            if (! $lockedJadwal || ! $this->jadwalBisaDibooking($lockedJadwal)) {
                return null;
            }

            $lockedJadwal->update(['tersedia' => false]);

            return Booking::create([
                'kode_booking' => 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'user_id' => auth()->id(),
                'jadwal_id' => $lockedJadwal->id,
                'keluhan' => $validated['keluhan'],
                'status' => 'menunggu_pembayaran',
            ]);
        });

        if (! $booking) {
            return redirect()->route('psikolog.show', $jadwal->psikolog_id)
                ->with('error', 'Maaf, jadwal ini baru saja dipesan orang lain atau sudah lewat.');
        }

        return redirect()->route('klien.booking.show', $booking)
            ->with('success', 'Booking berhasil dibuat. Silakan lakukan pembayaran dan unggah bukti transfer.');
    }

    public function show(Booking $booking): View
    {
        $this->pastikanPemilik($booking);

        $booking->load('jadwal.psikolog');

        return view('klien.booking.show', compact('booking'));
    }

    public function uploadBukti(Request $request, Booking $booking): RedirectResponse
    {
        $this->pastikanPemilik($booking);

        if (! in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diubah pada status booking saat ini.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'File bukti pembayaran wajib dipilih.',
            'bukti_bayar.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($booking->bukti_bayar) {
            Storage::disk('local')->delete($booking->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti_bayar', 'local');

        $booking->update([
            'bukti_bayar' => $path,
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->route('klien.booking.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function batal(Booking $booking): RedirectResponse
    {
        $this->pastikanPemilik($booking);

        if (! in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
            return back()->with('error', 'Booking yang sudah dikonfirmasi atau selesai tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $lockedBooking || ! in_array($lockedBooking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
                return;
            }

            $lockedBooking->update(['status' => 'dibatalkan']);
            $lockedBooking->jadwal()->update(['tersedia' => true]);
        });

        return redirect()->route('klien.booking.show', $booking)
            ->with('success', 'Booking telah dibatalkan dan jadwal kembali tersedia.');
    }

    public function lihatBukti(Booking $booking): BinaryFileResponse
    {
        $user = auth()->user();

        if (! $user->isAdmin() && $booking->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke bukti pembayaran ini.');
        }

        if (! $booking->bukti_bayar || ! Storage::disk('local')->exists($booking->bukti_bayar)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($booking->bukti_bayar));
    }

    private function pastikanPemilik(Booking $booking): void
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke data booking ini.');
        }
    }

    private function jadwalBisaDibooking(Jadwal $jadwal): bool
    {
        if (! $jadwal->tersedia) {
            return false;
        }

        $waktuMulai = Carbon::parse($jadwal->tanggal->toDateString() . ' ' . $jadwal->jam_mulai);

        return $waktuMulai->greaterThan(now());
    }
}
