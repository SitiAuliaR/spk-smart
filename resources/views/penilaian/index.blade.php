@extends('layouts.app')

@section('title', 'Hasil Perangkingan')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0 fw-bold">Hasil Perangkingan Proposal Penelitian</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">Rank</th>
                            <th>Nama Peneliti</th>
                            <th width="150">Total Nilai</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $item['alternative']->nama_peneliti }}</strong><br>
                            <small class="text-muted">{{ $item['alternative']->judul }}</small>
                        </td>

                        {{-- STATUS --}}
                        <td class="text-center">
                            @if ($item['status'] === 'sudah')
                                <span class="badge bg-success">Sudah Dinilai</span>
                            @else
                                <span class="badge bg-danger">Belum Dinilai</span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            @if ($item['status'] === 'sudah')
                                <a href="{{ route('penilaian.show', $item['alternative']->id) }}"
                                class="btn btn-info btn-sm">
                                    Lihat Nilai
                                </a>
                            @else
                                <a href="{{ route('penilaian.create', $item['alternative']->id) }}"
                                class="btn btn-primary btn-sm">
                                    Input Nilai
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Data alternatif belum tersedia
                        </td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-center mt-3">
                    {{ $alternatives->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection