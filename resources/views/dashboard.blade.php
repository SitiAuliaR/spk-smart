@extends('layouts.app')

@section('title', 'Dashboard')

@php
use App\Models\Alternative;
use App\Models\Variabel;
use App\Models\Penilaian;

/* ===============================
   STATISTIK
================================ */
$totalAlternatives = Alternative::count();
$totalVariabel     = Variabel::count();
$totalPenilaian    = Penilaian::count();

/* ===============================
   AMBIL DATA
================================ */
$alternatives = Alternative::all();
$variabels    = Variabel::all();
$penilaians   = Penilaian::all();

/* ===============================
   HITUNG MIN & MAX PER VARIABEL
================================ */
$minMax = [];

foreach ($variabels as $var) {
    $nilaiVar = $penilaians
        ->where('variabel_id', $var->id)
        ->pluck('nilai');

    if ($nilaiVar->count() > 0) {
        $minMax[$var->id] = [
            'min' => $nilaiVar->min(),
            'max' => $nilaiVar->max(),
        ];
    }
}

/* ===============================
   HITUNG SMART + RANKING
================================ */
$hasilRanking = [];

foreach ($alternatives as $alt) {
    $totalNilai = 0;
    $valid = true;

    foreach ($variabels as $var) {

        $nilai = $penilaians
            ->where('alternative_id', $alt->id)
            ->where('variabel_id', $var->id)
            ->first();

        if (!$nilai || !isset($minMax[$var->id])) {
            $valid = false;
            break;
        }

        $min = $minMax[$var->id]['min'];
        $max = $minMax[$var->id]['max'];

        if ($max == $min) {
            $normalisasi = 0;
        } else {
            if ($var->jenis === 'cost') {
                $normalisasi = ($max - $nilai->nilai) / ($max - $min);
            } else {
                $normalisasi = ($nilai->nilai - $min) / ($max - $min);
            }
        }

        $utility = $normalisasi * $var->bobot;
        $totalNilai += $utility;
    }

    if ($valid) {
        $hasilRanking[] = [
            'alternative' => $alt,
            'total' => $totalNilai
        ];
    }
}

/* ===============================
   URUTKAN & AMBIL RANK 1
================================ */
usort($hasilRanking, fn($a, $b) => $b['total'] <=> $a['total']);
$ranking1 = $hasilRanking[0] ?? null;
@endphp

@section('content')
<div class="container mt-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Dashboard</h3>

        <span class="text-muted small d-flex align-items-center gap-1">
            <i class="bi bi-calendar-event"></i>
            {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}
        </span>
    </div>


    {{-- Welcome --}}
    <div class="alert alert-success d-flex align-items-center gap-2">
        <i class="bi bi-person-check-fill fs-4"></i>
        <div>
            Selamat datang,
            <b>{{ auth()->user()->username }}</b>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">

        {{-- TOTAL PROPOSAL --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Total Proposal</h6>
                        <h2 class="fw-bold mb-0">{{ $totalAlternatives }}</h2>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- JUMLAH VARIABEL --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Jumlah Variabel</h6>
                        <h2 class="fw-bold mb-0">{{ $totalVariabel }}</h2>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="bi bi-sliders"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA PENILAIAN --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Data Penilaian</h6>
                        <h2 class="fw-bold mb-0">{{ $totalPenilaian }}</h2>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="bi bi-check2-square"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Ranking 1 (Highlight) --}}
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white py-2 d-flex align-items-center gap-2">
            <i class="bi bi-trophy-fill fs-5"></i>
            <strong>Proposal Terbaik (Ranking 1)</strong>
        </div>

        <div class="card-body text-center py-3">

            @if($ranking1)
                <span class="badge bg-warning text-dark mb-2">
                    🥇 Ranking 1
                </span>

                <h4 class="fw-bold mb-2">
                    {{ $ranking1['alternative']->judul }}
                </h4>

                <p class="mb-2 text-muted">
                    {{ $ranking1['alternative']->nama_peneliti }}
                </p>

                <div class="d-inline-block px-4 py-2 bg-success bg-opacity-10 rounded">
                    <span class="fw-bold text-success fs-5">
                        Nilai SMART:
                        {{ number_format($ranking1['total'], 4) }}
                    </span>
                </div>

            @else
                <p class="text-muted mb-0">
                    Belum ada data penilaian lengkap
                </p>
            @endif

        </div>
    </div>

</div>
@endsection