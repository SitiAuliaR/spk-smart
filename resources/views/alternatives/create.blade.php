@extends('layouts.app')

@section('title', 'Tambah Alternatif')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white text-center">
            <h5 class="mb-0 fw-bold">Tambah Proposal Penelitian</h5>
        </div>

        {{-- Body --}}
        <div class="card-body">
            <form action="{{ route('alternatives.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Peneliti</label>
                    <input type="text"
                           name="nama_peneliti"
                           class="form-control"
                           placeholder="Masukkan nama peneliti"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Penelitian</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           placeholder="Masukkan judul penelitian"
                           required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tahun</label>
                        <input type="number"
                               name="tahun"
                               class="form-control no-spinner"
                               placeholder="Contoh: 2025"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text"
                               name="bidang"
                               class="form-control"
                               placeholder="Contoh: Informatika">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('alternatives.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection