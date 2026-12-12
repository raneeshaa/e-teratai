<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Land;
use Illuminate\Http\Request;

class LandController extends Controller
{
    // Menampilkan semua lahan yang tersedia
    public function index(Request $request)
    {
        $lands = Land::where('status', 'available')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('tenant.lands.index', compact('lands'));
    }

    // Detail lahan
    public function show(Land $land)
    {
        return view('tenant.lands.show', compact('land'));
    }
}
