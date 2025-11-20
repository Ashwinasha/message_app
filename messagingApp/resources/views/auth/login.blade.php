@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg border-0" style="width: 420px; border-radius: 15px;">
        <div class="card-body p-4">

            <h3 class="text-center mb-4" style="font-weight: 600; color:#0d6efd;">
                Welcome Back 👋
            </h3>
            <p class="text-center text-muted mb-4">
                Login to continue to your dashboard
            </p>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email"
                           class="form-control form-control-lg @error('email') is-invalid @enderror"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your email"
                           required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Login Button --}}
                <div class="d-flex justify-content-center">
    <button type="submit" class="btn btn-primary w-50 btn-lg mt-2" style="border-radius: 10px;">
        Login
    </button>
</div>


                {{-- Register Link --}}
                <p class="text-center mt-3">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-primary fw-semibold">Register here</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
