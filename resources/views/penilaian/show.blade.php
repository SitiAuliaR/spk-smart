@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <strong>Detail Penilaian</strong>
    </div>

    <div class="card-body">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Variabel</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penilaian as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->variabel->nama_kriteria }}</td>
                    <td>{{ $item->nilai }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection