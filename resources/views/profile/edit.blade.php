@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-4 fw-bold">Edit Profil</h4>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- ALERT ERROR --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

           <form method="POST" action="{{ route('profile.updateName') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', Auth::user()->nama_lengkap) }}"
                        required
                    >
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('profile') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        Simpan Perubahan
                    </button>
                </div>
            </form>


        </div>
    </div>

</div>
@endsection