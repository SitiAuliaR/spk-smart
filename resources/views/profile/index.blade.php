@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-4 fw-bold">Profil Akun</h4>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            {{-- BUTTON EDIT --}}
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('profile.edit') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profil
                </a>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Nama Lengkap</div>
                <div class="col-md-9 fw-semibold">
                    {{ Auth::user()->nama_lengkap }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Role</div>
                <div class="col-md-9">
                    <span class="badge bg-success text-uppercase">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 text-muted">Total Akun Terdaftar</div>
                <div class="col-md-9 fw-semibold">
                    {{ $totalUser }} akun
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
