<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Psikolog;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $jumlahPsikolog = Psikolog::count();
        $jumlahKlien = User::where('role', 'klien')->count();
        $jumlahBooking = Booking::count();
        $menungguVerifikasi = Booking::where('status', 'menunggu_verifikasi')->count();

        $bookingPerluVerifikasi = Booking::with(['user', 'jadwal.psikolog'])
            ->where('status', 'menunggu_verifikasi')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahPsikolog',
            'jumlahKlien',
            'jumlahBooking',
            'menungguVerifikasi',
            'bookingPerluVerifikasi'
        ));
    }
}
