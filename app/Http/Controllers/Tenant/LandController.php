<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Land;
use Illuminate\Http\Request;

class LandController extends Controller
{
    // Menampilkan daftar lahan yang tersedia
    public function index(Request $request)
    {
        $lands = Land::query()
            ->where('status', 'tersedia')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('zone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tenant.lands.index', compact('lands'));
    }

    // Menampilkan detail lahan
    public function show(Land $land)
    {
        return view('tenant.lands.show', compact('land'));
    }
}
