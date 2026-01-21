@extends('layouts.app')

@section('title', 'Tambah Variabel')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0 fw-bold">Tambah Kriteria Penilaian (SMART)</h5>
        </div>

        {{-- Body --}}
        <div class="card-body">

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('variabel.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Kriteria</label>
                    <input type="text"
                           name="kode"
                           class="form-control"
                           placeholder="Contoh: C1"
                           value="{{ old('kode') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kriteria</label>
                    <input type="text"
                           name="nama_kriteria"
                           class="form-control"
                           placeholder="Contoh: Relevansi Topik"
                           value="{{ old('nama_kriteria') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Bobot</label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           max="1"
                           name="bobot"
                           class="form-control"
                           placeholder="Contoh: 0.30"
                           value="{{ old('bobot') }}"
                           required>


                    <small class="text-muted">
                        Total bobot seluruh variabel harus berjumlah <b>1.00</b>
                    </small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jenis Kriteria</label>
                    <select name="jenis" class="form-control" required>
                        <option value="benefit">Benefit</option>
                        <option value="cost">Cost</option>
                    </select>
                </div>

                {{-- Button --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('variabel.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Simpan Variabel
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection