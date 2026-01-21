@extends('layouts.app')

@section('title', 'Variabel Penilaian')

@section('content')
<div class="container mt-4">

    {{-- Card --}}
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Data Kriteria Penilaian (SMART)</h5>

            <a href="{{ route('variabel.create') }}" class="btn btn-light btn-sm">
                + Tambah Kriteria
            </a>
        </div>

        {{-- Body --}}
        <div class="card-body">

            {{-- Alert total bobot --}}
            @if ($totalBobot < 1)
                <div class="alert alert-warning">
                    ⚠️ Total bobot saat ini <b>{{ number_format($totalBobot, 2) }}</b><br>
                    Total bobot harus <b>1.00 (100%)</b> sesuai metode SMART
                </div>
            @elseif ($totalBobot > 1)
                <div class="alert alert-danger">
                    ❌ Total bobot melebihi <b>1.00</b> ({{ number_format($totalBobot, 2) }})<br>
                    Silakan kurangi bobot variabel
                </div>
            @else
                <div class="alert alert-success">
                    ✅ Total bobot sudah <b>1.00 (100%)</b> sesuai metode SMART
                </div>
            @endif

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th width="100">Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="120">Bobot</th>
                            <th width="160">jenis</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($variabel as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->kode }}</span>
                        </td>

                        <td class="text-start">
                            {{ $item->nama_kriteria }}
                        </td>
                        <td>
                            {{ number_format($item->bobot, 2) }}
                        </td>
                        <td>
                            @if ($item->jenis === 'benefit')
                                <span class="badge bg-success">Benefit</span>
                            @else
                                <span class="badge bg-danger">Cost</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('variabel.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('variabel.destroy', $item->id) }}"
                                method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Data kriteria belum tersedia
                        </td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection