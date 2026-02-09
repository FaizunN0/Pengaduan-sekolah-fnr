@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary"><i class="bi bi-shield-check"></i> SIPMAS</h2>
            <p class="text-muted">Sistem Pengaduan Masyarakat Sekolah</p>
        </div>

        <div class="card shadow-lg">
            <div class="card-body p-4 p-md-5">
                <h4 class="mb-4 fw-bold text-dark">Silahkan Masuk</h4>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted small">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 bg-light" placeholder="email@sekolah.sch.id" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 bg-light" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 btn-rounded fw-bold shadow-sm">
                        MASUK SEKARANG <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="text-center mt-4 text-muted small">
            &copy; 2026 UKK RPL - Paket 3
        </div>
    </div>
</div>
@endsection
