<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Variabel;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;


class PerangkinganController extends Controller
{
    private function hitungSMART()
    {
        $variabels = Variabel::all();
        $jumlahVariabel = $variabels->count();

        $alternatives = Alternative::withCount('penilaians')
            ->having('penilaians_count', '=', $jumlahVariabel)
            ->get();

        if ($alternatives->isEmpty()) {
            return collect();
        }

        $penilaians = Penilaian::whereIn(
            'alternative_id',
            $alternatives->pluck('id')
        )->get();

        /* ===============================
        * 1. NORMALISASI BOBOT
        * =============================== */
        $totalBobot = $variabels->sum('bobot');
        $bobot = [];

        foreach ($variabels as $v) {
            $bobot[$v->id] = $totalBobot > 0 ? $v->bobot / $totalBobot : 0;
        }

        /* ===============================
        * 2. MATRIX X
        * =============================== */
        $matrixX = [];

        foreach ($alternatives as $alt) {
            foreach ($variabels as $v) {
                $nilai = $penilaians
                    ->where('alternative_id', $alt->id)
                    ->where('variabel_id', $v->id)
                    ->first();

                $matrixX[$alt->id][$v->id] = $nilai->nilai ?? 0;
            }
        }

        /* ===============================
        * 3. MIN & MAX
        * =============================== */
        $max = $min = [];

        foreach ($variabels as $v) {
            $values = array_column($matrixX, $v->id);
            $max[$v->id] = max($values);
            $min[$v->id] = min($values);
        }

        /* ===============================
        * 4. HITUNG NILAI AKHIR
        * =============================== */
        $hasil = [];

        foreach ($matrixX as $altId => $nilaiVars) {
            $total = 0;

            foreach ($nilaiVars as $varId => $nilai) {
                $range = ($max[$varId] - $min[$varId]) ?: 1;
                $jenis = $variabels->firstWhere('id', $varId)->jenis;

                $normalisasi = $jenis === 'cost'
                    ? ($max[$varId] - $nilai) / $range
                    : ($nilai - $min[$varId]) / $range;

                $total += $normalisasi * $bobot[$varId];
            }

            $hasil[$altId] = $total;
        }

        arsort($hasil);

        /* ===============================
        * 5. HASIL AKHIR (UNTUK VIEW & CSV)
        * =============================== */
        $ranking = [];

        $rank = 1;
        foreach ($hasil as $altId => $nilai) {
            $alt = $alternatives->firstWhere('id', $altId);

            $ranking[] = [
                'rank'           => $rank++,
                'alternative_id' => $alt->id,
                'nama_peneliti'  => $alt->nama_peneliti
                                    ?? $alt->judul
                                    ?? $alt->nama_proposal,
                'total_nilai'    => round($nilai, 6),
            ];
        }

        return collect($ranking);
    }


    public function index(Request $request)
    {
        
        $ranking = $this->hitungSMART();
        
        $perPage = 10;
        $page = $request->get('page', 1);

        $rankingPaginator = new LengthAwarePaginator(
            $ranking->forPage($page, $perPage),
            $ranking->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('perangkingan.index', [
            'ranking' => $rankingPaginator
        ]);

    }



    public function detail($id)
    {
        $variabels = Variabel::all();
        $jumlahVariabel = $variabels->count();

        $alternatives = Alternative::withCount('penilaians')
            ->having('penilaians_count', '=', $jumlahVariabel)
            ->get();

        $penilaians = Penilaian::whereIn(
            'alternative_id',
            $alternatives->pluck('id')
        )->get();

        /* ===============================
        * 1. NORMALISASI BOBOT
        * =============================== */
        $totalBobot = $variabels->sum('bobot');
        $bobot = [];

        foreach ($variabels as $v) {
            $bobot[$v->id] = $totalBobot > 0 ? $v->bobot / $totalBobot : 0;
        }

        /* ===============================
        * 2. MATRIX X
        * =============================== */
        $matrixX = [];

        foreach ($alternatives as $alt) {
            foreach ($variabels as $v) {
                $nilai = $penilaians
                    ->where('alternative_id', $alt->id)
                    ->where('variabel_id', $v->id)
                    ->first();

                $matrixX[$alt->id][$v->id] = $nilai->nilai ?? 0;
            }
        }

        /* ===============================
        * 3. MIN & MAX
        * =============================== */
        $min = $max = [];

        foreach ($variabels as $v) {
            $values = array_column($matrixX, $v->id);
            $min[$v->id] = min($values);
            $max[$v->id] = max($values);
        }

        /* ===============================
        * 4. DETAIL ALTERNATIF TERPILIH
        * =============================== */
        $alternative = $alternatives->firstWhere('id', $id);
        $detailPerhitungan = [];
        $totalNilai = 0;

        foreach ($variabels as $v) {
            $nilai = $matrixX[$alternative->id][$v->id];
            $range = ($max[$v->id] - $min[$v->id]) ?: 1;

            $normalisasi = $v->jenis === 'cost'
                ? ($max[$v->id] - $nilai) / $range
                : ($nilai - $min[$v->id]) / $range;

            $utility = $normalisasi * $bobot[$v->id];
            $totalNilai += $utility;

            $detailPerhitungan[] = [
                'nama_kriteria' => $v->nama_kriteria,
                'jenis'         => strtoupper($v->jenis),
                'nilai_awal'    => $nilai,
                'min'           => $min[$v->id],
                'max'           => $max[$v->id],
                'normalisasi'   => round($normalisasi, 4),
                'bobot'         => round($bobot[$v->id], 4),
                'utility'       => round($utility, 4),
            ];
        }

        /* ===============================
        * 5. HITUNG RANKING GLOBAL
        * =============================== */
        $hasilAll = [];

        foreach ($matrixX as $altId => $nilaiVars) {
            $total = 0;

            foreach ($nilaiVars as $varId => $nilai) {
                $range = ($max[$varId] - $min[$varId]) ?: 1;
                $jenis = $variabels->firstWhere('id', $varId)->jenis;

                $normalisasiTmp = $jenis === 'cost'
                    ? ($max[$varId] - $nilai) / $range
                    : ($nilai - $min[$varId]) / $range;

                $total += $normalisasiTmp * $bobot[$varId];
            }

            $hasilAll[$altId] = $total;
        }

        arsort($hasilAll);

        $peringkatAlternatif = array_search($alternative->id, array_keys($hasilAll)) + 1;

        return view('perangkingan.detail', compact(
            'alternative',
            'detailPerhitungan',
            'totalNilai',
            'peringkatAlternatif'
        ));
    }


    /* =====================================================
     * RESET
     * ===================================================== */
    public function reset()
    {
        Penilaian::truncate();

        return redirect()->route('perangkingan.index')
            ->with('success', 'Data penilaian berhasil direset.');
    }

    public function downloadCsv()
    {
        $ranking = $this->hitungSMART();

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Ranking', 'Judul Proposal', 'Nilai Akhir'], ';');

        foreach ($ranking as $row) {
            fputcsv($handle, [
                $row['rank'],
                $row['nama_peneliti'],
                number_format($row['total_nilai'], 6, ',', ''),
            ], ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=hasil_perangkingan_smart.csv',
        ]);
    }


}