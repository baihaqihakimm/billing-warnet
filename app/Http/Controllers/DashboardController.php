<?php

namespace App\Http\Controllers;

use App\Models\BillingSession;
use App\Models\Pc;

class DashboardController extends Controller
{
    public function index()
    {
        $pcs = Pc::with(['category', 'activeSession'])
            ->orderBy('kode_pc')
            ->get();

        $stats = [
            'aktif' => $pcs->where('status', 'digunakan')->count(),
            'tersedia' => $pcs->where('status', 'tersedia')->count(),
            'maintenance' => $pcs->where('status', 'maintenance')->count(),
            'pendapatan_hari_ini' => (int) BillingSession::where('status', 'selesai')
                ->whereDate('waktu_selesai', today())
                ->sum('total_bayar'),
        ];

        return view('dashboard', compact('pcs', 'stats'));
    }
}
