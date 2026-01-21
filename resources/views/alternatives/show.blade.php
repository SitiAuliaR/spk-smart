@extends('layouts.app')

@section('title', 'Detail Alternatif')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white text-center">
            <h5 class="mb-0 fw-bold">Detail Proposal Penelitian</h5>
        </div>

        {{-- Body --}}
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <tr>
                    <th width="30%" class="table-light">Nama Peneliti</th>
                    <td>{{ $alternative->nama_peneliti }}</td>
                </tr>
                <tr>
                    <th class="table-light">Judul Penelitian</th>
                    <td>{{ $alternative->judul }}</td>
                </tr>
                <tr>
                    <th class="table-light">Tahun</th>
                    <td>{{ $alternative->tahun }}</td>
                </tr>
                <tr>
                    <th class="table-light">Kategori</th>
                    <td>{{ $alternative->bidang }}</td>
                </tr>
            </table>

            {{-- Section tambahan (opsional, siap dikembangkan) --}}
            <div class="alert alert-info mt-4 mb-0">
                <strong>Catatan:</strong> Data ini digunakan sebagai alternatif dalam
                proses penilaian dan perangkingan menggunakan metode SMART.
            </div>
        </div>

        {{-- Footer --}}
        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('alternatives.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>
@endsection