@extends('layouts.app')

@section('title', 'Detail Perangkingan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white d-flex align-items-center">
            <h5 class="mb-0 fw-bold mx-auto">
                Detail Perangkingan
            </h5>

            <a href="{{ route('perangkingan.index') }}" class="btn btn-light btn-sm">
                Kembali
            </a>
        </div>

        {{-- Body --}}
        <div class="card-body p-0">

            {{-- Info Peneliti --}}
            <table class="table table-bordered mb-3">
                <tr>
                    <th width="25%">Nama Peneliti</th>
                    <td>{{ $alternative->nama_peneliti }}</td>
                </tr>
                <tr>
                    <th>Judul Proposal</th>
                    <td>{{ $alternative->judul }}</td>
                </tr>
                <tr>
                    <th>Total Nilai SMART</th>
                    <td>{{ number_format($totalNilai, 4) }}</td>
                </tr>
                <tr>
                    <th>Ranking</th>
                    <td>
                        <span class="badge bg-success">
                            {{ $peringkatAlternatif }}
                        </span>
                    </td>
                </tr>
            </table>

            {{-- Rincian Penilaian --}}
            <table class="table table-bordered">
                <thead class="table-light text-center">
                    <tr>
                        <th>Kriteria</th>
                        <th>Jenis</th>
                        <th>Nilai</th>
                        <th>Min</th>
                        <th>Max</th>
                        <th>Normalisasi</th>
                        <th>Bobot</th>
                        <th>Utility</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detailPerhitungan as $d)
                    <tr>
                        <td>{{ $d['nama_kriteria'] }}</td>
                        <td class="text-center">
                            @if (strtolower($d['jenis']) === 'cost')
                                <span class="badge bg-danger">
                                    COST
                                </span>
                            @else
                                <span class="badge bg-success">
                                    BENEFIT
                                </span>
                            @endif
                         </td>
                        <td class="text-center">{{ $d['nilai_awal'] }}</td>
                        <td class="text-center">{{ $d['min'] }}</td>
                        <td class="text-center">{{ $d['max'] }}</td>
                        <td class="text-center">{{ $d['normalisasi'] }}</td>
                        <td class="text-center">{{ $d['bobot'] }}</td>
                        <td class="text-center fw-bold">{{ $d['utility'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="7" class="text-end">Total Nilai SMART</th>
                        <th class="text-center">{{ round($totalNilai, 4) }}</th>
                    </tr>
                    <tr>
                        <th colspan="7" class="text-end">Ranking</th>
                        <th class="text-center">#{{ $peringkatAlternatif }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection