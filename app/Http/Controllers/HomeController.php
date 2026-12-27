<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik STIKES Nusantara Medika.
     */
    public function index(): View
    {
        // Data wahana/lahan praktik dapat dipindahkan ke database (model Wahana).
        // Untuk saat ini data dikelola di sisi front-end (JS) sesuai desain awal.
        return view('home');
    }
}
