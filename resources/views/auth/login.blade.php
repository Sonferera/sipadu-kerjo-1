@extends('layouts.auth')

@section('content')
    <div class="login-container d-flex flex-column flex-lg-row">
        <!-- Left Side with App Info -->
        <div class="login-left d-none d-lg-flex col-lg-6">
            <div class="text-center text-lg-start">
                <img src="{{ asset('images/logo-white.png') }}" alt="SIPADU Logo" class="logo img-fluid" onerror="this.src='https://via.placeholder.com/150?text=SIPADU'">
                <h1 class="display-5 fw-bold mb-3">Sistem Informasi Pelayanan Administrasi Dukuh Kerjo 1</h1>
                <p class="lead">Selamat datang di sistem informasi pelayanan administrasi dukuh terpadu. Masuk untuk mengakses layanan administrasi dengan mudah dan cepat.</p>
                
                <div class="mt-5">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        <span>Pelayanan yang cepat dan terintegrasi</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        <span>Proses administrasi yang mudah</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>
                        <span>Keamanan data terjamin</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side with Login Form -->
        <div class="login-right col-lg-6">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Masuk ke Akun</h2>
                <p class="text-muted">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-4" autocomplete="off"> 
                @csrf

                <!-- Username -->
                <div class="form-floating mb-3">
                    <input 
                        type="text" 
                        class="form-control @error('username') is-invalid @enderror" 
                        id="username" 
                        name="username" 
                        value="{{ old('username') }}" 
                        placeholder="Nama Pengguna"
                        required 
                        autofocus
                    >
                    <label for="username">Nama Pengguna</label>
                </div>

                <!-- Password -->
                <div class="form-floating mb-3">
                    <div class="input-group">
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password" 
                            placeholder="Kata Sandi"
                            required
                            autocomplete="off"
                        >
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-4">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        name="remember" 
                        id="remember" 
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="remember">
                        Ingat saya
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i> Masuk
                    </button>
                </div>

                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                            Lupa kata sandi?
                        </a>
                    </div>
                @endif

                <div class="text-center mt-4">
                    <p class="mb-0">Belum punya akun? <a href="#" class="text-decoration-none fw-bold">Hubungi Admin</a></p>
                </div>
            </form>
        </div>
    </div>
@endsection
