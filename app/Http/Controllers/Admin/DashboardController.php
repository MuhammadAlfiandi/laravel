<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeSite;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     */
    public function index(): View
    {
        $stats = [
            'totalWahana' => 0,
            'totalMouAktif' => 0,
            'totalProdi' => 0,
            'totalKota' => 0,
        ];

        $practiceSites = collect();
        $dbWarning = null;

        try {
            if (Schema::hasTable('practice_sites')) {
                $stats = [
                    'totalWahana' => PracticeSite::count(),
                    'totalMouAktif' => PracticeSite::where('mou_status', 'MoU Aktif')->count(),
                    'totalProdi' => PracticeSite::distinct('study_program')->count('study_program'),
                    'totalKota' => PracticeSite::distinct('city')->count('city'),
                ];

                $practiceSites = PracticeSite::orderBy('study_program')->orderBy('name')->get();
            } else {
                $dbWarning = 'Tabel practice_sites belum ada. Jalankan migration dan seeder.';
            }
        } catch (Throwable $e) {
            Log::warning('Dashboard admin gagal memuat data: '.$e->getMessage());
            $dbWarning = 'Data lahan praktik belum bisa dimuat. Pastikan migration database sudah dijalankan.';
        }

        return view('admin.dashboard', compact('stats', 'practiceSites', 'dbWarning'));
    }
}
