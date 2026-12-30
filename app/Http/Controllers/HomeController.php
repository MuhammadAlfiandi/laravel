<?php

namespace App\Http\Controllers;

use App\Models\PracticeSite;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik STIKES Nusantara Medika.
     */
    public function index(): View
    {
        $practiceSites = collect();

        try {
            if (Schema::hasTable('practice_sites')) {
                $practiceSites = PracticeSite::orderBy('id')->get();
            }
        } catch (Throwable $e) {
            Log::warning('Beranda gagal memuat data: '.$e->getMessage());
        }

        return view('home', compact('practiceSites'));
    }
}
