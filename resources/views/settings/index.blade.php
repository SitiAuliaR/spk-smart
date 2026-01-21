@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    <div class="row">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm border-0">


        
                <div class="card-header bg-success text-white">
                    <i class="bi bi-shield-lock me-2"></i> Pengaturan Akun
                </div>

                <div class="card-body">
                    <h6 class="mb-3 text-muted">Ubah Password</h6>

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Password Lama</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password Baru</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection