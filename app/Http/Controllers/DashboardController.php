<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Variabel;
use App\Models\Penilaian;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlternatives = Alternative::count();
        $totalVariabel     = Variabel::count();
        $totalPenilaian    = Penilaian::count();

        // 🔑 AMBIL RANKING 1
        $ranking1 = HasilPerangkingan::orderBy('nilai_akhir', 'desc')->first();

        return view('dashboard', compact(
            'totalAlternatives',
            'totalVariabel',
            'totalPenilaian',
            'ranking1'
        ));
    }
}
