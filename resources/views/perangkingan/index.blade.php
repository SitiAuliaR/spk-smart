@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white text-center">
            <h5 class="mb-0 fw-bold">Hasil Perangkingan Metode SMART</h5>
        </div>

        {{-- Table --}}
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th style="width: 15%">Ranking</th>
                        <th>Nama Peneliti</th>
                        <th style="width: 25%">Total Nilai SMART</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ranking as $data)
                        <tr>
                            {{-- Ranking --}}
                            <td class="text-center">
                                {{ $data['rank'] ?? '-' }}
                            </td>

                            {{-- Nama Peneliti --}}
                            <td>
                                @if (!empty($data['alternative_id']))
                                    <a href="{{ route('perangkingan.detail', $data['alternative_id']) }}"
                                       class="text-decoration-none fw-semibold text-dark">
                                        {{ $data['nama_peneliti'] ?? '-' }}
                                    </a>
                                @else
                                    <span class="fw-semibold text-dark">
                                        {{ $data['nama_peneliti'] ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            {{-- Total Nilai --}}
                            <td class="text-center">
                                {{ number_format($data['total_nilai'] ?? 0, 4, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Belum ada data penilaian
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Action --}}
        <div class="d-flex justify-content-end mt-2 me-2 gap-2">
            <form action="{{ route('perangkingan.reset') }}" method="POST"
                  onsubmit="return confirm('Yakin ingin reset semua penilaian?')">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Reset Perangkingan
                </button>
            </form>

            <a href="{{ route('perangkingan.download') }}"
               class="btn btn-outline-success">
                <i class="bi bi-download"></i> Download CSV
            </a>
        </div>

        {{-- Pagination --}}
        @if ($ranking instanceof \Illuminate\Pagination\AbstractPaginator)
        <div class="mt-3 d-flex justify-content-center">
            {{ $ranking->links() }}
        </div>
        @endif

    </div>
</div>
@endsection