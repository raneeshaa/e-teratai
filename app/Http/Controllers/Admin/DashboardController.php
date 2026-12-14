<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard administrator.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $summary = [
            'total_tenants' => 0,
            'total_properties' => 0,
            'active_applications' => 0,
            'pending_payments' => 0,
            'open_tickets' => 0,
        ];

        return view('admin.dashboard', [
            'user' => $user,
            'summary' => $summary,
        ]);
    }
}

