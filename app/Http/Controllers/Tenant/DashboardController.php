<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $summary = [
            'active_tickets' => 0,
            'pending_applications' => 0,
            'completed_payments' => 0,
        ];

        $recentActivities = [];

        $services = [
            [
                'title' => 'Tiket Naik Menara Teratai',
                'description' => 'Nikmati panorama kota dan taman teratai dari dek observasi.',
                'starting_price' => 25000,
                'action_label' => 'Pilih Jadwal',
                'route' => 'tenant.tickets.index',
            ],
            [
                'title' => 'Pengajuan Sewa Lahan',
                'description' => 'Telusuri kavling lahan tersedia untuk kebutuhan komersial.',
                'action_label' => 'Lihat Daftar Lahan',
                'route' => 'tenant.lands.index',
            ],
        ];

        return view('tenant.dashboard', [
            'user' => $user,
            'summary' => $summary,
            'recentActivities' => $recentActivities,
            'services' => $services,
        ]);
    }
}