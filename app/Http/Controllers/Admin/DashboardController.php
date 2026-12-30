<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeSite;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     */
    public function index(): View
    {
        $stats = [
            'totalWahana' => PracticeSite::count(),
            'totalMouAktif' => PracticeSite::where('mou_status', 'MoU Aktif')->count(),
            'totalProdi' => PracticeSite::distinct('study_program')->count('study_program'),
            'totalKota' => PracticeSite::distinct('city')->count('city'),
        ];

        $practiceSites = PracticeSite::orderBy('study_program')->orderBy('name')->get();

        return view('admin.dashboard', compact('stats', 'practiceSites'));
    }
}
