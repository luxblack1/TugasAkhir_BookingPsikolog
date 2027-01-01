<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with(['user', 'jadwal.psikolog'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->get();

        return view('admin.booking.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'jadwal.psikolog']);

        return view('admin.booking.show', compact('booking'));
    }

    public function konfirmasi(Request $request, Booking $booking): RedirectResponse
    {
        $booking->load('jadwal');

        if (! in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
            return back()->with('error', 'Booking ini tidak berada pada status yang dapat dikonfirmasi.');
        }

        $rules = [
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ];

        if ($booking->jadwal->mode === 'online') {
            $rules['link_meet'] = ['required', 'url', 'max:255'];
        }

        $validated = $request->validate($rules, [
            'link_meet.required' => 'Tautan Google Meet wajib diisi untuk sesi online.',
            'link_meet.url' => 'Format tautan Google Meet harus berupa URL yang valid (contoh: https://meet.google.com/...).',
        ]);

        $booking->update([
            'status' => 'dikonfirmasi',
            'link_meet' => $booking->jadwal->mode === 'online' ? $validated['link_meet'] : null,
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        return redirect()->route('admin.booking.show', $booking)
            ->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function tolak(Request $request, Booking $booking): RedirectResponse
    {
        if (! in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
            return back()->with('error', 'Booking ini tidak berada pada status yang dapat ditolak.');
        }

        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar klien mengetahui penyebabnya.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $lockedBooking || ! in_array($lockedBooking->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
                return;
            }

            $lockedBooking->update([
                'status' => 'ditolak',
                'catatan_admin' => $validated['catatan_admin'],
            ]);

            $lockedBooking->jadwal()->update(['tersedia' => true]);
        });

        return redirect()->route('admin.booking.show', $booking)
            ->with('success', 'Booking telah ditolak dan jadwal dikembalikan menjadi tersedia.');
    }

    public function selesai(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'dikonfirmasi') {
            return back()->with('error', 'Hanya booking berstatus dikonfirmasi yang dapat ditandai selesai.');
        }

        $booking->update(['status' => 'selesai']);

        return redirect()->route('admin.booking.show', $booking)
            ->with('success', 'Sesi konseling telah ditandai selesai.');
    }
}
