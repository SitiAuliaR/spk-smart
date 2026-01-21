@extends('layouts.app')

@section('title', 'Input Penilaian')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">

        {{-- Header --}}
        <div class="card-header bg-info text-white">
            <h5 class="mb-0 fw-bold">
                Form Penilaian Proposal Penelitian
            </h5>
        </div>

        {{-- Body --}}
        <div class="card-body">

            <div class="mb-3">
                <strong>Nama Peneliti:</strong> {{ $alternative->nama_peneliti }} <br>
                <small class="text-muted">
                    Judul: {{ $alternative->judul }}
                </small>
            </div>

            <form action="{{ route('penilaian.store') }}" method="POST">
                @csrf

                <input type="hidden" name="alternative_id" value="{{ $alternative->id }}">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Variabel Penilaian</th>
                                <th width="150">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($variabel as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-start">
                                    <strong>{{ $item->nama_kriteria }}</strong><br>
                                    <small class="text-muted">
                                        Bobot: {{ $item->bobot }}
                                    </small>
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        name="nilai[{{ $item->id }}]"
                                        class="form-control nilai"
                                        min="0"
                                        max="10000"
                                        required
                                    >
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Simpan Penilaian
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>
@endsection