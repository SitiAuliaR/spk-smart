@extends('layouts.app')

@section('title', 'Data Alternatif')

@section('content')
<div class="container mt-2">
    <div class="mb-2 mt-3 d-flex gap-2">
        @foreach ([2022, 2023, 2024, 2025] as $tahun)
            <a href="{{ route('alternatives.index', ['tahun' => $tahun]) }}"
            class="btn {{ $tahunAktif == $tahun ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $tahun }}
            </a>
        @endforeach

        <a href="{{ route('alternatives.index') }}"
        class="btn btn-outline-secondary">
            Semua Tahun
        </a>
    </div>
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white d-flex align-items-center">
            <h5 class="mb-0 fw-bold mx-auto">
                Data Alternatif (Peneliti)
            </h5>

            <a href="{{ route('alternatives.create') }}" class="btn btn-light btn-sm">
                + Tambah Variabel
            </a>

        </div>

        {{-- Body --}}
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Peneliti</th>
                        <th>Judul</th>
                        <th width="8%">Tahun</th>
                        <th width="15%">Kategori</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alternatives as $alt)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $alt->nama_peneliti }}</td>
                        <td>{{ $alt->judul }}</td>
                        <td class="text-center">{{ $alt->tahun }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary">
                                {{ $alt->bidang }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('alternatives.show', $alt->id) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="{{ route('alternatives.edit', $alt->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('alternatives.destroy', $alt->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus data?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada data alternatif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-3">
                {{ $alternatives->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection