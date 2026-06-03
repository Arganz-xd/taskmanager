@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="text-center mb-4">
                <i class="bi bi-check2-square text-primary" style="font-size: 3rem;"></i>
                <h4 class="mt-2 fw-bold">TaskApp</h4>
                <p class="text-muted small">Kelola tugas Anda dengan mudah</p>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Login</h5>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="contoh@email.com" autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>

                    <hr>
                    <p class="text-center mb-0 small text-muted">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-primary fw-semibold">Daftar di sini</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
@endsection
